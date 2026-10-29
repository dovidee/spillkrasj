<p align="center">
  <img alt="SpillKrasj" src="frontend/spillkrasj-logo.webp" width="480">
</p>

# SpillKrasj

SpillKrasj er et ticketsystem hvor gamere kan laste opp .DMP-filer og skjermbilder for å feilsøke krasj i alle spill.

## Innhold

- [Kom i gang](#kom-i-gang)
- [Prosjektstruktur](#prosjektstruktur)
- [Sikkerhet og arkitektur](#sikkerhet-og-arkitektur)
- [Diagrammer](docs/architecture.md)
- [Gjenstår](docs/GJENSTAR.md)

## Kom i gang

**Krav:** XAMPP med PHP 8.4 eller nyere, fordi `mb_trim()` kom i 8.4. mbstring må være på (`mb_trim()`, `mb_strlen()`).


1. Legg mappen i `C:\xampp\htdocs\spillkrasj\`.
2. Lag includes/config.local.inc.php (ligger ikke i git):
   ```php
   <?php
   /**
    * Lokale innstillinger for nettstedet. Ligger ikke i Git.
    *
    * @since 2.0.0
    */

   // ---------------------------------- NØKKEL -----------------------------------
   // ALDRI I GIT: Tilfeldig 256-bits nøkkel som signerer tilbakestillingslenken
   // med HMAC. Alle som har den, kan forfalske lenker.
   const HEMMELIG_NOKKEL = 'lim inn 64 tegn fra bin2hex(random_bytes(32))';

   // ---------------------------------- ADRESSE ----------------------------------
   // Et forfalsket Host-felt i HTTP-hodet kan la en angriper lage falske
   // lenker. Det kan gi forgiftede lenker for nytt passord, for eksempel med
   // "Host: evil.no". NETTSTED_URL beskytter mot dette.
   const NETTSTED_URL = 'http://localhost/spillkrasj/';
   ```
3. Start Apache i XAMPP og åpne http://localhost/spillkrasj/.
4. Logg inn med `admin@spillkrasj.no` / `admin`.

**Tilbakestille passord:** be om ny lenke på password-reset.php. Lenken skrives til XAMPP sin apache/logs/error.log i stedet for å sendes på e-post, og varer i 60 sekunder. For å se alle dummy-e-poster (registrering og tilbakestilling), åpne PowerShell og skriv:
```powershell
Select-String -Path C:\xampp\apache\logs\error.log -Pattern "TEST-E-POST"
```
Åpne lenken i samme nettleser.

## Prosjektstruktur

PHP og frontend er skilt: frontend/ har ingen PHP, bare CSS, JavaScript og bilder.

| Mappe | Inneholder | Filtype |
|---|---|---|
| / (rot) | Sidene man åpner i nettleseren, f.eks. profile.php. **Bare PHP**: leser skjemaet, sjekker det, husker det i `$_SESSION`, og tar til slutt med views/header.inc.php, `views/pages/<samme navn>.inc.php` og views/footer.inc.php | .php |
| includes/ | Felles PHP for alle sidene: setup.inc.php (lastes først på hver side og lager objektene), error-handling.inc.php (gjør PHP-feil om til unntak og viser en generell feilside), config.local.inc.php (hemmelig nøkkel og `NETTSTED_URL`, ikke i git), functions.inc.php (konstanter, sikreTekst(), validering), login-guard.inc.php | .inc.php |
| includes/classes/ | Tre klasser, en per fil: Bruker (user), SakKilde (ticket-source) og Spillkatalog (game-catalog) | .lib.php |
| includes/data/ | Testdata til databasen kommer: bruker, tickets, spill, innboks | .inc.php |
| views/ | PHP-filer som skriver ut HTML-en, med `<?= ?>`, `foreach` og `if` (som gangetabellen i kapittel 4): header.inc.php, footer.inc.php, form-errors.inc.php, status-popup.inc.php, form-logo.inc.php, new-ticket-popup.inc.php, logout-popup.inc.php | .inc.php |
| views/pages/ | HTML-en for hver side, samme navn som siden i roten. Sider med faner eller flere kort (index, profile, tickets) har en undermappe med delene | .inc.php |
| frontend/ | **Ingen PHP.** hero.html (3D-heroen), navbar-logo.html (logoen), css/, js/, logo, favicon, covers/ (spillbilder), models/ (3D-modeller til heroen) | CSS, JS, bilder |

**3D-modeller (CC BY, Sketchfab):** `frontend/models/rainbow_six_siege_drone/`, `runescape_wizardhat/` og `dead_by_daylight_-_demogorgon/`. Skaper og lisens står i license.txt i hver mappe. Finnes ikke en modell, vises coverbildet i stedet.

## Sikkerhet og arkitektur

Diagrammer over dataflyten: [docs/architecture.md](docs/architecture.md).

**Klasser:** tre klasser for det som har data: Bruker (konto, passord og tilbakestillingslenke), SakKilde (saker) og Spillkatalog (spill). Objektene lages i setup.inc.php med testdataene fra includes/data/. `$_SESSION` brukes direkte, uten egne klasser rundt. I sprint 4 bytter vi testdataene med PDO-spørringer i de samme klassene.

**Sikkerhet:**
- **CSRF:** engangskode i alle skjemaer, sjekket med `hash_equals()` på hver POST og byttet etterpå (setup.inc.php).
- **Passord:** Argon2id (`password_hash()`), og regler etter NIST SP 800-63B-4 (`finnPassordFeil()`).
- **Innlogging:** `session_regenerate_id(true)` mot sesjonsfiksering, og HttpOnly på sesjonscookien. Registrering og glemt passord gir samme svar uansett om e-posten finnes.
- **Tilbakestilling:** HMAC-signert lenke som utløper og slutter å virke når passordet endres, `NETTSTED_URL` mot falske lenker, og `Referrer-Policy: no-referrer`.
- **XSS:** tekst fra brukere og data skrives ut med `sikreTekst()`.
- **Feil:** advarsler blir unntak, og brukeren ser bare en generell feilmelding (error-handling.inc.php).

includes/ og views/ er stengt for nettleseren med .htaccess (`Require all denied`). frontend/ er åpen, så nettleseren får hentet CSS, JS og bilder.

> **Sjekk:** .htaccess virker bare hvis Apache tillater det (`AllowOverride`). Åpne includes/functions.inc.php og views/header.inc.php under siden i XAMPP og bekreft at du får 403 på begge.

**Produksjon:** ikke nødvendig for lokal utvikling. Skjul serverversjonen i xampp/apache/conf/extra/httpd-default.conf:
```
ServerTokens Prod
ServerSignature Off
```
Med `ServerTokens Full` (standard) står det `Apache/2.4.58 (Win64) OpenSSL/3.1.3`. Etter endringen sier Server-headeren bare Apache, uten versjon. Filen brukes bare hvis `Include conf/extra/httpd-default.conf` i httpd.conf ikke har `#` foran.

Skjul PHP-versjonen i xampp/php/php.ini:
```
expose_php = Off
```
Da forsvinner `X-Powered-By: PHP/8.4.27`. `ServerTokens` rører ikke denne headeren. Start Apache på nytt etterpå, PHP leser php.ini bare når Apache starter.

Dette er herding som gjør det vanskeligere å finne kjente sårbarheter, men erstatter ikke oppdatert programvare.
