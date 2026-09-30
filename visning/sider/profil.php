<?php
// HTML for profilen. Logikken ligger i profil.php.
// Fanen vi står på får aria-current="page" fra ariaCurrent(). Utseendet (oransje strek) står i
// frontend/css/app.css under .fane, så her er det ingen klasser som byttes ut med PHP.
?>
<div class="space-y-8">
  <div class="border-b skillelinje pb-6">
    <h1 class="text-2xl font-black text-white">Brukerprofil</h1>
    <p class="text-sm dempet mt-1">Administrer dine kontoinnstillinger, passord og tilknyttede spill.</p>
  </div>

  <nav class="flex gap-6 border-b skillelinje text-sm font-medium" aria-label="Profilfaner">
    <?php foreach ($faner as $nokkel => $navn): ?>
      <a href="?fane=<?= escape($nokkel) ?>" class="fane" <?= ariaCurrent($nokkel === $aktivFane) ?>><?= escape($navn) ?></a>
    <?php endforeach; ?>
  </nav>

  <?php
  $feilKlasse = 'max-w-xl';
  require __DIR__ . '/../feilmeldinger.php';
  ?>

  <?php if ($aktivFane === 'profil'): ?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

      <form method="post" action="profil.php?fane=profil" class="kort lg:col-span-2 p-6 space-y-6">
        <?= csrfFelt() ?>
        <input type="hidden" name="handling" value="profil">
        <h2 class="text-sm font-bold uppercase tracking-wider dempet">Grunnleggende informasjon</h2>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 items-center border-b skillelinje pb-6">
          <div class="flex items-center gap-4">
            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-linear-to-tr from-yellow-400 to-orange-600 text-xl font-black text-neutral-950 shadow-lg">
              <?= escape($initialer) ?>
            </div>
          </div>
          <div class="sm:col-span-2">
            <label for="brukernavn" class="etikett">Brukernavn</label>
            <!-- Brukernavnet kan ikke endres ennå, derfor readonly og uten name (sendes ikke med skjemaet). -->
            <input type="text" id="brukernavn" value="<?= escape($bruker['brukernavn']) ?>" class="felt" readonly>
          </div>
        </div>

        <div class="border-b skillelinje pb-6">
          <label for="epost" class="etikett">E-post</label>
          <input type="email" id="epost" name="epost" required maxlength="<?= EPOST_MAKS ?>"
                 value="<?= escape($bruker['epost']) ?>" class="felt">
        </div>

        <div>
          <label for="bio" class="etikett">Bio / Om meg</label>
          <textarea id="bio" name="bio" rows="4" maxlength="<?= BIO_MAKS ?>" class="felt"
                    placeholder="Skriv litt om dine favorittspill og maskinvare..."><?= escape($bruker['bio']) ?></textarea>
        </div>

        <div class="flex justify-end pt-2">
          <button type="submit" class="knapp-hoved">
            <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i><span>Lagre endringer</span>
          </button>
        </div>
      </form>

      <aside class="space-y-6">
        <div class="kort p-6 space-y-4">
          <h2 class="text-sm font-bold uppercase tracking-wider dempet">Kontoen din</h2>
          <dl class="text-sm">
            <div class="flex items-center justify-between py-2 border-b skillelinje">
              <dt class="text-gray-300">Rolle</dt>
              <dd class="font-bold text-yellow-400"><?= escape($rolle) ?></dd>
            </div>
            <div class="flex items-center justify-between py-2">
              <dt class="text-gray-300">Medlem siden</dt>
              <dd class="font-mono dempet"><?= escape($medlemSiden) ?></dd>
            </div>
          </dl>
        </div>

        <div class="kort p-6 space-y-4">
          <div class="flex items-center justify-between">
            <h2 class="text-sm font-bold uppercase tracking-wider dempet">Dine spill</h2>
            <a href="velgspill.php" class="tekstknapp text-xs">Legg til</a>
          </div>

          <?php if (empty($spill)): ?>
            <p class="innfelt p-4 text-center text-sm text-gray-300">Du har ikke valgt noen spill ennå.</p>
          <?php else: ?>
            <ul class="space-y-2">
              <?php foreach ($spill as $id => $favoritt): ?>
                <li class="innfelt flex items-center gap-3 p-2 text-sm">
                  <img src="<?= escape($favoritt['bilde']) ?>" alt="" class="h-10 w-10 shrink-0 rounded-lg object-cover">
                  <span class="flex-1"><?= escape($favoritt['tittel']) ?></span>
                  <?php if (count($spill) > 1): ?>
                    <form method="post" action="profil.php?fane=profil">
                      <?= csrfFelt() ?>
                      <input type="hidden" name="handling" value="fjernspill">
                      <input type="hidden" name="spillid" value="<?= escape($id) ?>">
                      <button type="submit" class="px-2 text-lg leading-none dempet hover:text-rose-400"
                              title="Fjern <?= escape($favoritt['tittel']) ?>"
                              aria-label="Fjern <?= escape($favoritt['tittel']) ?>">&times;</button>
                    </form>
                  <?php endif; ?>
                </li>
              <?php endforeach; ?>
            </ul>
            <?php if (count($spill) === 1): ?>
              <p class="text-xs dempet">Du må ha minst ett favorittspill.</p>
            <?php endif; ?>
          <?php endif; ?>

          <a href="velgspill.php" class="tekstknapp text-xs">Endre spill</a>
        </div>
      </aside>
    </div>

  <?php elseif ($aktivFane === 'passord'): ?>
    <form method="post" action="profil.php?fane=passord" class="kort max-w-xl p-6 space-y-6">
      <?= csrfFelt() ?>
      <input type="hidden" name="handling" value="passord">
      <h2 class="text-lg font-bold text-white">Endre passord</h2>
      <div class="space-y-4">
        <div>
          <label for="naavaerendepassord" class="etikett">Nåværende passord</label>
          <input type="password" id="naavaerendepassord" name="naavaerendepassord" required maxlength="<?= PASSORD_MAKS ?>"
                 placeholder="••••••••••••" class="felt">
        </div>
        <div>
          <label for="passord" class="etikett">Nytt passord</label>
          <input type="password" id="passord" name="passord" required minlength="8" maxlength="<?= PASSORD_MAKS ?>"
                 placeholder="••••••••••••" class="felt">
        </div>
        <div>
          <label for="bekreftpassord" class="etikett">Bekreft nytt passord</label>
          <input type="password" id="bekreftpassord" name="bekreftpassord" required minlength="8" maxlength="<?= PASSORD_MAKS ?>"
                 placeholder="••••••••••••" class="felt">
        </div>
        <button type="submit" class="knapp-hoved">Oppdater passord</button>
      </div>
    </form>

  <?php elseif ($aktivFane === 'varsler'): ?>
    <form method="post" action="profil.php?fane=varsler" class="kort max-w-xl p-6 space-y-6">
      <?= csrfFelt() ?>
      <input type="hidden" name="handling" value="varsler">
      <h2 class="text-lg font-bold text-white">Varslingsinnstillinger</h2>
      <div class="space-y-4">
        <?php foreach ($varsler as $nokkel => $varsel): ?>
          <label class="flex items-center gap-3 cursor-pointer">
            <input type="checkbox" name="varsler[<?= escape($nokkel) ?>]" class="avkryssing" <?= $varsel['pa'] ? 'checked' : '' ?>>
            <span class="text-sm font-medium"><?= escape($varsel['tekst']) ?></span>
          </label>
        <?php endforeach; ?>
        <button type="submit" class="knapp-hoved">Lagre innstillinger</button>
      </div>
    </form>
  <?php endif; ?>
</div>
