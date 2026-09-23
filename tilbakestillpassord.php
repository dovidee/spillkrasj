<?php
$sidetittel = 'Tilbakestill passord | SpillKrasj';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/funksjoner.php';

$feil = [];
$varsel = '';
$epost = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $epost = trim($_POST['epost'] ?? '');

    if (!filter_var($epost, FILTER_VALIDATE_EMAIL)) {
        $feil[] = 'Skriv inn en gyldig e-postadresse.';
    } else {
        // Vi sender ingen e-post ennå, så vi viser bare hva passordet er satt til.
        $varsel = 'Passordet er tilbakestilt til "' . $standardPassord . '".';
        $epost = '';
    }
}

require __DIR__ . '/includes/header.php';
?>

<?php if ($varsel): ?>
  <div id="varsel" class="fixed top-5 right-5 z-50 flex w-full max-w-xs items-center gap-3 rounded-lg border border-ink/10 bg-white p-4 text-sm text-ink shadow-lg" role="status">
    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-krasj/10 text-krasj font-bold">✓</span>
    <span class="flex-1"><?= escape($varsel) ?></span>
    <button type="button" onclick="document.getElementById('varsel').remove()" class="text-ink/40 hover:text-ink" aria-label="Lukk">&times;</button>
  </div>
<?php endif; ?>

<section class="bg-gray-50 dark:bg-gray-900">
  <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto lg:py-0">
      <a href="index.php" class="flex items-center mb-6 text-2xl font-semibold text-gray-900 dark:text-white">
          <img class="w-32 h-32 mr-2" src="/ticketsystem/assets/favicon.ico" alt="logo">
      </a>
      <div class="w-full bg-white rounded-lg shadow dark:border md:mt-0 sm:max-w-md xl:p-0 dark:bg-gray-800 dark:border-gray-700">
          <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
              <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl dark:text-white">
                  Tilbakestill passord
              </h1>

              <?php if (!empty($feil)): ?>
                <ul class="space-y-1 rounded-lg border border-red-300 bg-red-50 p-3 text-sm text-red-700">
                  <?php foreach ($feil as $f): ?>
                    <li><?= escape($f) ?></li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>

              <form class="space-y-4 md:space-y-6" method="post" action="tilbakestillpassord.php">
                  <div>
                      <label for="epost" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Din epost</label>
                      <input type="email" name="epost" id="epost" value="<?= escape($epost) ?>" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:border-krasj focus:outline-none block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" placeholder="navn@spillkrasj.no" required>
                  </div>
                  <div class="flex items-center justify-between">
                      <a href="kontaktoss.php" class="text-sm font-medium text-krasj hover:underline">Trenger du fortsatt hjelp til å logge inn?</a>
                  </div>
                  <button type="submit" class="w-full text-white bg-krasj hover:bg-krasj/90 focus:ring-4 focus:outline-none focus:ring-krasj/30 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Tilbakestill passord</button>
                  <p class="text-sm font-light text-gray-500 dark:text-gray-400">
                      Husker du passordet? <a href="login.php" class="font-medium text-krasj hover:underline">Logg inn her</a>
                  </p>
              </form>
          </div>
      </div>
  </div>
</section>

<?php
require __DIR__ . '/includes/footer.php';
?>
