<?php
/**
 * HTML-en til profile.php.
 *
 * @since 2.0.0
 * @var array<string, string> $faner
 * @var string $aktivFane
 * @var Bruker $bruker
 * @var array<string, array> $spill
 * @var array<string, array{tekst: string, pa: bool}> $varsler
 * @var Csrf $csrf
 */
?>
<div class="space-y-8">
  <div class="border-b skillelinje pb-6">
    <h1 class="text-2xl font-black text-white">Brukerprofil</h1>
    <p class="text-sm dempet mt-1">Administrer dine kontoinnstillinger, passord og tilknyttede spill.</p>
  </div>

  <nav class="flex gap-6 border-b skillelinje text-sm font-medium" aria-label="Profilfaner">
    <?php foreach ($faner as $nokkel => $navn): ?>
      <a href="?fane=<?= sikreTekst($nokkel) ?>" class="fane" <?= markerGjeldendeSide($nokkel === $aktivFane) ?>><?= sikreTekst($navn) ?></a>
    <?php endforeach; ?>
  </nav>

  <?php
  $feilKlasse = 'max-w-xl';
  require __DIR__ . '/../error-messages.inc.php';
  ?>

  <?php if ($aktivFane === 'profil'): ?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

      <form method="post" action="profile.php?fane=profil" class="kort lg:col-span-2 p-6 space-y-6">
        <?= $csrf->lagFelt() ?>
        <input type="hidden" name="handling" value="profil">
        <h2 class="text-sm font-bold uppercase tracking-wider dempet">Grunnleggende informasjon</h2>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 items-center border-b skillelinje pb-6">
          <div class="flex items-center gap-4">
            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-linear-to-tr from-yellow-400 to-orange-600 text-xl font-black text-neutral-950 shadow-lg">
              <?= sikreTekst($bruker->initialer) ?>
            </div>
          </div>
          <div class="sm:col-span-2">
            <label for="brukernavn" class="etikett">Brukernavn</label>
            <input type="text" id="brukernavn" value="<?= sikreTekst($bruker->brukernavn) ?>" class="felt" readonly>
          </div>
        </div>

        <div class="border-b skillelinje pb-6">
          <label for="epost" class="etikett">E-post</label>
          <input type="email" id="epost" name="epost" required maxlength="<?= EPOST_MAKS ?>"
                 value="<?= sikreTekst($bruker->epost) ?>" class="felt">
        </div>

        <div>
          <label for="bio" class="etikett">Om meg</label>
          <textarea id="bio" name="ommeg" rows="4" maxlength="<?= OM_MEG_MAKS ?>" class="felt"
                    placeholder="Skriv litt om dine favorittspill og maskinvare..."><?= sikreTekst($bruker->omMeg) ?></textarea>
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
              <dd class="font-bold text-yellow-400"><?= sikreTekst($bruker->visningsrolle) ?></dd>
            </div>
            <div class="flex items-center justify-between py-2">
              <dt class="text-gray-300">Medlem siden</dt>
              <dd class="font-mono dempet"><?= sikreTekst($bruker->medlemSiden) ?></dd>
            </div>
          </dl>
        </div>

        <div class="kort p-6 space-y-4">
          <div class="flex items-center justify-between">
            <h2 class="text-sm font-bold uppercase tracking-wider dempet">Dine spill</h2>
            <a href="game-selection.php" class="tekstknapp text-xs">Legg til</a>
          </div>

          <?php if (empty($spill)): ?>
            <p class="innfelt p-4 text-center text-sm text-gray-300">Du har ikke valgt noen spill ennå.</p>
          <?php else: ?>
            <ul class="space-y-2">
              <?php foreach ($spill as $spillId => $favoritt): ?>
                <li class="innfelt flex items-center gap-3 p-2 text-sm">
                  <img src="<?= sikreTekst($favoritt['bilde']) ?>" alt="" class="h-10 w-10 shrink-0 rounded-lg object-cover">
                  <span class="flex-1"><?= sikreTekst($favoritt['tittel']) ?></span>
                  <?php if (count($spill) > 1): ?>
                    <form method="post" action="profile.php?fane=profil">
                      <?= $csrf->lagFelt() ?>
                      <input type="hidden" name="handling" value="fjernspill">
                      <input type="hidden" name="spillid" value="<?= sikreTekst($spillId) ?>">
                      <button type="submit" class="px-2 text-lg leading-none dempet hover:text-rose-400"
                              title="Fjern <?= sikreTekst($favoritt['tittel']) ?>"
                              aria-label="Fjern <?= sikreTekst($favoritt['tittel']) ?>">&times;</button>
                    </form>
                  <?php endif; ?>
                </li>
              <?php endforeach; ?>
            </ul>
            <?php if (count($spill) === 1): ?>
              <p class="text-xs dempet">Du må ha minst ett favorittspill.</p>
            <?php endif; ?>
          <?php endif; ?>

          <a href="game-selection.php" class="tekstknapp text-xs">Endre spill</a>
        </div>
      </aside>
    </div>

  <?php elseif ($aktivFane === 'passord'): ?>
    <form method="post" action="profile.php?fane=passord" class="kort max-w-xl p-6 space-y-6">
      <?= $csrf->lagFelt() ?>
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
          <input type="password" id="passord" name="passord" required minlength="<?= PASSORD_MIN ?>" maxlength="<?= PASSORD_MAKS ?>"
                 placeholder="••••••••••••" class="felt">
        </div>
        <div>
          <label for="bekreftpassord" class="etikett">Bekreft nytt passord</label>
          <input type="password" id="bekreftpassord" name="bekreftpassord" required minlength="<?= PASSORD_MIN ?>" maxlength="<?= PASSORD_MAKS ?>"
                 placeholder="••••••••••••" class="felt">
        </div>
        <button type="submit" class="knapp-hoved">Oppdater passord</button>
      </div>
    </form>

  <?php elseif ($aktivFane === 'varsler'): ?>
    <form method="post" action="profile.php?fane=varsler" class="kort max-w-xl p-6 space-y-6">
      <?= $csrf->lagFelt() ?>
      <input type="hidden" name="handling" value="varsler">
      <h2 class="text-lg font-bold text-white">Varslingsinnstillinger</h2>
      <div class="space-y-4">
        <?php foreach ($varsler as $nokkel => $varsel): ?>
          <label class="flex items-center gap-3 cursor-pointer">
            <input type="checkbox" name="varsler[<?= sikreTekst($nokkel) ?>]" class="avkryssing" <?= $varsel['pa'] ? 'checked' : '' ?>>
            <span class="text-sm font-medium"><?= sikreTekst($varsel['tekst']) ?></span>
          </label>
        <?php endforeach; ?>
        <button type="submit" class="knapp-hoved">Lagre innstillinger</button>
      </div>
    </form>
  <?php endif; ?>
</div>
