<?php
$sidetittel = 'Registrer | SpillKrasj';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/funksjoner.php';

$feil = [];
$epost = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $epost = trim($_POST['epost'] ?? '');
    $passord = $_POST['passord'] ?? '';
    $bekreftPassord = $_POST['bekreftpassord'] ?? '';
    $godtattVilkar = isset($_POST['vilkar']);

    if (!filter_var($epost, FILTER_VALIDATE_EMAIL)) {
        $feil[] = 'Skriv inn en gyldig e-postadresse.';
    } elseif ($epost === $bruker['epost']) {
        $feil[] = 'Det finnes allerede en konto med denne e-postadressen.';
    }
    if (strlen($passord) < 8) {
        $feil[] = 'Passordet må være minst 8 tegn.';
    }
    if ($passord !== $bekreftPassord) {
        $feil[] = 'Passordene er ikke like.';
    }
    if (!$godtattVilkar) {
        $feil[] = 'Du må godta vilkårene og betingelsene.';
    }

    if (empty($feil)) {
        // Kontoen lagres ikke noe sted ennå, men vi logger inn så flyten henger sammen.
        loggInn();
        // Rett etter registrering får brukeren velge favorittspill.
        header('Location: /ticketsystem/velgspill.php');
        exit;
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="bg-gray-50 dark:bg-gray-900">
  <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto lg:py-0">
      <a href="index.php" class="flex items-center mb-6 text-2xl font-semibold text-gray-900 dark:text-white">
          <img class="w-32 h-32 mr-2" src="/ticketsystem/assets/favicon.ico" alt="logo">
      </a>
      <div class="w-full bg-white rounded-lg shadow dark:border md:mt-0 sm:max-w-md xl:p-0 dark:bg-gray-800 dark:border-gray-700">
          <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
              <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl dark:text-white">
                  Opprett en konto
              </h1>

              <?php if (!empty($feil)): ?>
                <ul class="space-y-1 rounded-lg border border-red-300 bg-red-50 p-3 text-sm text-red-700">
                  <?php foreach ($feil as $f): ?>
                    <li><?= escape($f) ?></li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>

              <form class="space-y-4 md:space-y-6" method="post" action="registrer.php">
                  <div>
                      <label for="epost" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Din epost</label>
                      <input type="email" name="epost" id="epost" value="<?= escape($epost) ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-krasj focus:outline-none block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" placeholder="navn@spillkrasj.no" required>
                  </div>
                  <div>
                      <label for="passord" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Passord</label>
                      <input type="password" name="passord" id="passord" minlength="8" placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-krasj focus:outline-none block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" required>
                  </div>
                  <div>
                      <label for="bekreftpassord" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Bekreft passord</label>
                      <input type="password" name="bekreftpassord" id="bekreftpassord" minlength="8" placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:border-krasj focus:outline-none block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" required>
                  </div>
                  <div class="flex items-start">
                      <div class="flex items-center h-5">
                        <input id="vilkar" name="vilkar" type="checkbox" class="w-4 h-4 border border-gray-300 rounded bg-gray-50 accent-krasj" required>
                      </div>
                      <div class="ml-3 text-sm">
                        <label for="vilkar" class="font-light text-gray-500 dark:text-gray-300">Jeg godtar <a class="font-medium text-krasj hover:underline" href="vilkar.php">Vilkårene og betingelser</a></label>
                      </div>
                  </div>
                  <button type="submit" class="w-full text-white bg-krasj hover:bg-krasj/90 focus:ring-4 focus:outline-none focus:ring-krasj/30 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Opprett en konto</button>
                  <p class="text-sm font-light text-gray-500 dark:text-gray-400">
                      Har allerede en konto? <a href="login.php" class="font-medium text-krasj hover:underline">Logg inn her</a>
                  </p>
              </form>
          </div>
      </div>
  </div>
</section>

<?php
require __DIR__ . '/includes/footer.php';
?>
