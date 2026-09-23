<?php
$sidetittel = 'Profil | SpillKrasj';
require_once __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/krev-innlogging.php';
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/funksjoner.php';
require_once __DIR__ . '/includes/spill-lagring.php';

$faner = [
    'profil'  => 'Profil',
    'passord' => 'Passord',
    'varsler' => 'Varsler',
];

$aktivFane = $_GET['fane'] ?? 'profil';
if (!array_key_exists($aktivFane, $faner)) {
    $aktivFane = 'profil';
}

$initialer = strtoupper(substr($bruker['brukernavn'], 0, 2));

$feil = [];
$melding = '';
$varslerPa = false;

if (isset($_GET['spill']) && $_GET['spill'] === 'lagret') {
    $melding = 'Spillene dine er oppdatert.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $handling = $_POST['handling'] ?? '';

    if ($handling === 'profil') {
        $epost = trim($_POST['epost'] ?? '');
        $bio = trim($_POST['bio'] ?? '');

        if (!filter_var($epost, FILTER_VALIDATE_EMAIL)) {
            $feil[] = 'Ugyldig e-postadresse.';
        }
        if (mb_strlen($bio) > 500) {
            $feil[] = 'Bio kan ikke være lengre enn 500 tegn.';
        }

        $bruker['epost'] = $epost;
        $bruker['bio'] = $bio;

        if (empty($feil)) {
            $melding = 'Profilen er oppdatert.';
        }
    } elseif ($handling === 'passord') {
        $naavaerendePassord = $_POST['naavaerendepassord'] ?? '';
        $passord = $_POST['passord'] ?? '';
        $bekreftPassord = $_POST['bekreftpassord'] ?? '';

        // $standardPassord godtas her av samme grunn som i login.php
        if ($naavaerendePassord !== $bruker['passord'] && $naavaerendePassord !== $standardPassord) {
            $feil[] = 'Nåværende passord er feil.';
        }
        if (strlen($passord) < 8) {
            $feil[] = 'Passordet må være minst 8 tegn.';
        }
        if ($passord !== $bekreftPassord) {
            $feil[] = 'Passordene er ikke like.';
        }
        if ($passord === $naavaerendePassord) {
            $feil[] = 'Det nye passordet må være forskjellig fra det nåværende.';
        }

        if (empty($feil)) {
            $melding = 'Passordet er endret.';
        }
    } elseif ($handling === 'fjernspill') {
        $fjernId = $_POST['spillid'] ?? '';
        $spillIder = hentSpillIder();

        if (count($spillIder) <= 1) {
            $feil[] = 'Du må ha minst ett favorittspill.';
        } elseif (!in_array($fjernId, $spillIder, true)) {
            $feil[] = 'Dette spillet ligger ikke blant favorittene dine.';
        } else {
            lagreSpillIder(array_diff($spillIder, [$fjernId]));
            $melding = 'Spillet er fjernet.';
        }
    } elseif ($handling === 'varsler') {
        $varslerPa = isset($_POST['varsler']);
        $melding = $varslerPa ? 'E-postvarsler er slått på.' : 'E-postvarsler er slått av.';
    }
}

$spill = hentBrukerensSpill();
?>

<div class="mx-auto max-w-5xl">

  <nav class="mb-8 flex gap-8 border-b border-ink/10" aria-label="Profilfaner">
    <?php foreach ($faner as $nokkel => $navn): ?>
      <a href="?fane=<?= escape($nokkel) ?>"
         class="-mb-px border-b-2 pb-3 <?= $nokkel === $aktivFane
             ? 'border-krasj font-semibold text-ink'
             : 'border-transparent text-ink/50 hover:text-ink' ?>"
         <?= $nokkel === $aktivFane ? 'aria-current="page"' : '' ?>>
        <?= escape($navn) ?>
      </a>
    <?php endforeach; ?>
  </nav>

  <div class="grid gap-10 lg:grid-cols-[1fr_16rem]">

    <section>
      <?php if (!empty($feil)): ?>
        <ul class="mb-6 space-y-1 rounded-lg border border-red-300 bg-red-50 p-4 text-sm text-red-700">
          <?php foreach ($feil as $f): ?>
            <li><?= escape($f) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php elseif ($melding): ?>
        <p class="mb-6 rounded-lg border border-green-300 bg-green-50 p-4 text-sm text-green-700">
          <?= escape($melding) ?>
        </p>
      <?php endif; ?>

      <?php if ($aktivFane === 'profil'): ?>
      <h2 class="mb-4 text-sm font-semibold text-ink/60">Grunnleggende informasjon</h2>

      <form method="post" action="profil.php?fane=profil">
        <input type="hidden" name="handling" value="profil">
        <div class="grid overflow-hidden rounded-lg border border-ink/10 bg-white sm:grid-cols-2">

          <div class="flex items-center gap-4 border-b border-ink/10 p-5 sm:border-r">
            <div class="flex h-14 w-14 items-center justify-center rounded-full bg-ink text-lg font-bold text-krasj">
              <?= escape($initialer) ?>
            </div>
          </div>

          <div class="border-b border-ink/10 p-5">
            <p class="mb-1 text-xs text-ink/50">Brukernavn</p>
            <p class="py-1 text-ink"><?= escape($bruker['brukernavn']) ?></p>
          </div>

          <div class="border-b border-ink/10 p-5 sm:col-span-2">
            <label for="epost" class="mb-1 block text-xs text-ink/50">E-post</label>
            <input type="email" id="epost" name="epost" required
                   value="<?= escape($bruker['epost']) ?>"
                   class="-mx-2 w-full rounded border border-transparent px-2 py-1 text-ink
                          hover:border-ink/10 focus:border-krasj focus:outline-none">
          </div>

          <div class="p-5 sm:col-span-2">
            <label for="bio" class="mb-1 block text-xs text-ink/50">Bio</label>
            <textarea id="bio" name="bio" rows="4" maxlength="500"
                      class="-mx-2 w-full resize-y rounded border border-transparent px-2 py-1 text-ink
                             hover:border-ink/10 focus:border-krasj focus:outline-none"><?= escape($bruker['bio']) ?></textarea>
          </div>
        </div>

        <button type="submit"
                class="mt-6 w-full rounded-lg bg-krasj px-5 py-3 font-semibold text-white
                       hover:bg-krasj/90 focus:outline-none focus:ring-4 focus:ring-krasj/30">
          Lagre endringer
        </button>
      </form>

      <?php elseif ($aktivFane === 'passord'): ?>
      <h2 class="mb-4 text-sm font-semibold text-ink/60">Bytt passord</h2>
      <form method="post" action="profil.php?fane=passord" class="space-y-4 rounded-lg border border-ink/10 bg-white p-5">
        <input type="hidden" name="handling" value="passord">
        <div>
          <label for="naavaerendepassord" class="mb-1 block text-xs text-ink/50">Nåværende passord</label>
          <input type="password" id="naavaerendepassord" name="naavaerendepassord" required
                 class="w-full rounded border border-ink/10 px-2 py-1 text-ink focus:border-krasj focus:outline-none">
        </div>
        <div>
          <label for="passord" class="mb-1 block text-xs text-ink/50">Nytt passord</label>
          <input type="password" id="passord" name="passord" required minlength="8"
                 class="w-full rounded border border-ink/10 px-2 py-1 text-ink focus:border-krasj focus:outline-none">
        </div>
        <div>
          <label for="bekreftpassord" class="mb-1 block text-xs text-ink/50">Bekreft passord</label>
          <input type="password" id="bekreftpassord" name="bekreftpassord" required minlength="8"
                 class="w-full rounded border border-ink/10 px-2 py-1 text-ink focus:border-krasj focus:outline-none">
        </div>
        <button type="submit" class="w-full rounded-lg bg-krasj px-5 py-3 font-semibold text-white hover:bg-krasj/90">
          Bytt passord
        </button>
      </form>

      <?php elseif ($aktivFane === 'varsler'): ?>
      <h2 class="mb-4 text-sm font-semibold text-ink/60">E-postvarsler</h2>
      <form method="post" action="profil.php?fane=varsler" class="space-y-4 rounded-lg border border-ink/10 bg-white p-5">
        <input type="hidden" name="handling" value="varsler">
        <label class="flex items-center gap-3 text-sm text-ink">
          <input type="checkbox" name="varsler" <?= $varslerPa ? 'checked' : '' ?> class="h-4 w-4 accent-krasj">
          Send meg e-post når det kommer svar på en ticket
        </label>
        <button type="submit" class="w-full rounded-lg bg-krasj px-5 py-3 font-semibold text-white hover:bg-krasj/90">
          Lagre varsler
        </button>
      </form>
      <?php endif; ?>
    </section>

    <aside class="space-y-8">
      <div>
        <h2 class="mb-3 text-sm font-semibold text-ink/60">Kontoen din</h2>
        <dl class="space-y-2 rounded-lg border border-ink/10 bg-white p-4 text-sm">
          <div class="flex justify-between">
            <dt class="text-ink/50">Rolle</dt>
            <dd class="font-medium"><?= escape(ucfirst($bruker['rolle'])) ?></dd>
          </div>
          <div class="flex justify-between">
            <dt class="text-ink/50">Medlem siden</dt>
            <dd class="font-medium"><?= escape(date('d.m.Y', strtotime($bruker['opprettet']))) ?></dd>
          </div>
        </dl>
      </div>

      <div>
        <h2 class="mb-3 text-sm font-semibold text-ink/60">Dine spill</h2>

        <?php if (empty($spill)): ?>
          <p class="rounded-lg border border-ink/10 bg-white p-4 text-sm text-ink/50">Du har ikke valgt noen spill ennå.</p>
        <?php else: ?>
          <ul class="space-y-2">
            <?php foreach ($spill as $id => $favoritt): ?>
              <li class="flex items-center gap-3 rounded border border-ink/10 bg-white p-2 text-sm">
                <img src="<?= escape($favoritt['bilde']) ?>" alt="" class="h-10 w-10 shrink-0 rounded bg-ink object-contain">
                <span class="flex-1"><?= escape($favoritt['tittel']) ?></span>
                <?php if (count($spill) > 1): ?>
                  <form method="post" action="profil.php?fane=<?= escape($aktivFane) ?>">
                    <input type="hidden" name="handling" value="fjernspill">
                    <input type="hidden" name="spillid" value="<?= escape($id) ?>">
                    <button type="submit" class="px-1 text-lg leading-none text-ink/30 hover:text-krasj"
                            title="Fjern <?= escape($favoritt['tittel']) ?>"
                            aria-label="Fjern <?= escape($favoritt['tittel']) ?>">&times;</button>
                  </form>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
          <?php if (count($spill) === 1): ?>
            <p class="mt-2 text-xs text-ink/40">Du må ha minst ett favorittspill.</p>
          <?php endif; ?>
        <?php endif; ?>

        <a href="velgspill.php" class="mt-3 inline-block text-sm font-medium text-krasj hover:underline">Endre spill</a>
      </div>
    </aside>

  </div>
</div>

<?php
require __DIR__ . '/includes/footer.php';
?>
