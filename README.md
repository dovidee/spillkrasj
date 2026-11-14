<p align="center">
  <img alt="SpillKrasj" src="frontend/spillkrasj-logo.webp" width="480">
</p>

# SpillKrasj

SpillKrasj er et ticketsystem hvor gamere sender inn krasjrapporter og skjermbilder, og kundestøtten feilsøker krasjene.

## Innhold

- [Minimumskrav](#minimumskrav)
- [Oppsett fra bunnen](#oppsett-fra-bunnen)
- [Feilsøking](#feilsøking)
- [Prøv det](#prøv-det)
- [Kodestandard](#kodestandard)
- [Systemarkitektur](#systemarkitektur)
- [Ressurser](#ressurser)

## Minimumskrav

- XAMPP med **PHP 8.4 eller nyere**, fordi `mb_trim()` kom i 8.4.
- Apache og MySQL (MariaDB) fra XAMPP.
- PHP-utvidelsene mbstring og pdo_mysql. Begge er på som standard i XAMPP.
- Internett i nettleseren. Tailwind og skriftene hentes fra nettet.

## Oppsett fra bunnen

Du gjør fem ting, og du trenger ikke å redigere noen filer.

### 1. Legg mappen på plass

Mappen skal ligge i `C:\xampp\htdocs\spillkrasj\`.

### 2. Start Apache og MySQL

Åpne XAMPP Control Panel og trykk **Start** på både Apache og MySQL.

### 3. Lag databasen og databasebrukeren

Åpne http://localhost/phpmyadmin, velg fanen **SQL**, lim inn dette og trykk **Utfør**:

```sql
CREATE DATABASE spillkrasj CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'app_user'@'localhost' IDENTIFIED BY 'donotuseinproduction949';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE ON `spillkrasj`.* TO 'app_user'@'localhost';
CREATE USER IF NOT EXISTS 'backup_user'@'localhost' IDENTIFIED BY 'donotuseinproduction517';
GRANT SELECT, CREATE, INSERT ON `spillkrasj`.* TO 'backup_user'@'localhost';
FLUSH PRIVILEGES;
```

Tabellene lager nettstedet selv i steg 4.

### 4. Åpne nettstedet

Gå til http://localhost/spillkrasj/.

Første besøk gir to valg: **Initialiser databasen** lager de 12 tabellene og demodataene, **Gjenopprett fra sikkerhetskopi** leser inn `C:\ProgramData\SpillKrasj\spillkrasj.sql`. Hvert steg vises i statusloggen på startskjermen, og du sendes videre til innloggingen.

Innstillingene ligger ferdige i `includes/config.local.inc.php`: nøkkelen, adressen `http://localhost/spillkrasj/` og databasepassordet fra steg 3. `includes/config.local.cnf` har innloggingen til `backup_user`, som `mysqldump` og `mysql` leser. Filen ligger i git under utvikling. I produksjon skal den i .gitignore, med ny nøkkel og nytt passord.

Oppsettet låser seg med filen `includes/installed.lock`, så det kjører bare en gang.

### 5. Logg inn

Alle demobrukerne har passordet `admin`.

| E-post | Rolle | Ser |
|---|---|---|
| `mika@spillkrasj.no`, `nora@spillkrasj.no` | bruker | Bare egne saker |
| `lukas@spillkrasj.no` | t1 | Alle saker, KrasjQL |
| `elias@spillkrasj.no` | t2 | Alle saker, får eskalerte saker i innboksen |
| `admin@spillkrasj.no` | admin | Alt, kan slette svar og sperre brukere |

## Feilsøking

Startskjermen sier hva som er galt. Detaljene står i `C:\xampp\apache\logs\error.log`.

| Startskjermen sier | Gjør dette |
|---|---|
| Kunne ikke koble til databasen | Sjekk at MySQL er startet i XAMPP og at SQL-en i steg 3 er kjørt. Hadde du `app_user` fra før med et annet passord, skriv det passordet i `DB_PASS` i includes/config.local.inc.php. |
| Oppsettet stoppet | `app_user` mangler trolig `CREATE` på databasen. Kjør `GRANT`-linjen i steg 3 på nytt. |

**Begynne på nytt:**

- **Kjøre oppsettet en gang til:** slett `includes/installed.lock` og åpne http://localhost/spillkrasj/. Tabeller som finnes blir stående, og demodata legges bare inn når brukertabellen er tom.
- **Tømme alt:** kjør `DROP DATABASE spillkrasj;` i phpMyAdmin som root, kjør SQL-en i steg 3 på nytt, slett `includes/installed.lock` og åpne nettstedet.

## Prøv det

**Som bruker (mika):**

1. Gå til **Spill**, velg RuneLite og trykk **Ny sak**.
2. Velg Krasjrapport og lim inn `runelite,0xC0000005,jvm.dll,42`. Dette er en kjent krasj, så `spillkrasj` svarer med løsningen og lukker saken.
3. Trykk **Gjenåpne saken** for å åpne den igjen.
4. Lag en sak til med Skjermbilde. Den har ingen feilkode før kundestøtten fyller den inn.

**Som kundestøtte (lukas):**

1. Gå til **Saker**, velg Rainbow Six Siege og bruk KrasjQL-feltet øverst. De tre knappene under feltet er ferdige eksempler.
2. Kjør `SPILL r6 TKT 1`. Trykk **Endre sak**, legg til elias (T2) som ansvarlig og sett status til Eskalert. Eskalert er grået ut til en T2 står på saken.
3. Logg inn som elias. Varselet ligger i **Innboks**, med en knapp rett til saken.
4. Åpne en sak og trykk **Endre sak** under profilbildet for å sette status, prioritet, feilkode og ansvarlige, eller låse saken.

**Som admin:** åpne en sak for å slette et svar, eller trykk på et brukernavn for å se profilen, sperre brukeren eller endre rollen. På **Profil** ligger **Sikkerhetskopi av database**.

**Tilbakestille passord:** be om ny lenke på password-reset.php. Lenken skrives til `C:\xampp\apache\logs\error.log` i stedet for å sendes på e-post, og varer i 60 sekunder. Åpne lenken i samme nettleser.

**Finne hendelser i loggen:** hver type hendelse har sin egen merkelapp i `error.log`.

| Merkelapp | Hendelse | Eksempel på linje |
|---|---|---|
| `[PASSORD-ENDRING]` | Lenke for nytt passord | `[PASSORD-ENDRING] Til: mika@spillkrasj.no \| http://localhost/spillkrasj/new-password.php?epost=...` |
| `[KONTO-FINNES]` | Registrering med en e-post som har konto | `[KONTO-FINNES] Til: mika@spillkrasj.no \| Du har allerede en konto. Logg inn eller tilbakestill passordet.` |
| `[SPERRET-BRUKER]` | Admin sperrer en bruker eller opphever sperringen | `[SPERRET-BRUKER] admin sperret mika.` |
| `[ROLLE-ENDRING]` | Admin endrer en rolle | `[ROLLE-ENDRING] admin endret rollen til mika fra bruker til t1.` |
| `[SIKKERHETSKOPI]` | Admin tar sikkerhetskopi, eller en sjekksum stemmer ikke | `[SIKKERHETSKOPI] admin tok sikkerhetskopi av databasen.` |

Åpne PowerShell og filtrer på en merkelapp:

```powershell
Select-String -Path C:\xampp\apache\logs\error.log -Pattern "PASSORD-ENDRING"
Select-String -Path C:\xampp\apache\logs\error.log -Pattern "KONTO-FINNES"
Select-String -Path C:\xampp\apache\logs\error.log -Pattern "SPERRET-BRUKER"
Select-String -Path C:\xampp\apache\logs\error.log -Pattern "ROLLE-ENDRING"
Select-String -Path C:\xampp\apache\logs\error.log -Pattern "SIKKERHETSKOPI"
```

## Kodestandard

Reglene står i [docs/STANDARD.md](docs/STANDARD.md) og [docs/KOMMENTAR.md](docs/KOMMENTAR.md). De viktigste:

- Databasekolonner, skjemafelt og tekst brukeren ser er på norsk. Funksjonsnavn, hjelpevariabler, kommentarer og filnavn er på engelsk.
- En funksjon heter det den returnerer. `emailErrors()` returnerer en liste med feil.
- Forberedte spørringer med `?` og `execute([...])`. Ikke `bindValue()`, `bindParam()` eller `declare(strict_types=1)`.
- Rekkefølgen øverst i en side er `db.inc.php`, `requireLogin()`, `checkCsrf()`, og til slutt visningen.
- Linjer under 80 tegn i PHP-koden, og ingen avsluttende `?>` i rene PHP-filer.

Utseendet følger [docs/PALETT.md](docs/PALETT.md): fargene, terminalskriftene og CRT-stilen.

## Systemarkitektur

### Prosjektstruktur

PHP og frontend er skilt. frontend/ har ingen PHP, bare CSS, JavaScript og bilder.

| Mappe | Inneholder | Filtype |
|---|---|---|
| / (rot) | Sidene man åpner i nettleseren. index.php er oppsettet og sender videre til home.php, som er hovedsiden. Hver side leser skjemaet, sjekker det, lagrer i databasen, og tar til slutt med views/header.inc.php, `views/pages/<samme navn>.inc.php` og views/footer.inc.php | .php |
| includes/ | Felles PHP, se listen under | .inc.php |
| views/ | PHP-filer som skriver ut HTML-en: header, footer, feilmeldinger, popuper og startskjermen (start-screen.inc.php, en hel side uten header) | .inc.php |
| views/pages/ | HTML-en for hver side, samme navn som siden i roten. Sider med flere deler (home, profile, tickets, ticket) har en undermappe | .inc.php |
| frontend/ | hero.html (3D-heroen), navbar-logo.html (logoen), mascot.svg (maskoten og favicon), css/, js/, covers/ (spillbilder), models/ (3D-modeller) | CSS, JS, bilder |

**Filene i includes/:**

| Fil | Gjør |
|---|---|
| db.inc.php | Lastes først på hver side. Starter sesjonen, laster de andre filene og kobler til databasen |
| config.local.inc.php | Nøkkel, adresse og databasepassord. Ligger i git under utvikling, skal i .gitignore i produksjon |
| error-handling.inc.php | Gjør PHP-feil om til unntak og viser en generell feilmelding |
| security.inc.php | `escapeHtml()`, CSRF, `requireLogin()`, `hasRole()`, `redirect()` |
| validation.inc.php | All validering |
| functions.inc.php | Hjelpere for visningene, og `showStartScreen()` |
| users.inc.php, tickets.inc.php, inbox.inc.php | Spørringene for brukere, saker og innboks |
| krasjql.inc.php | KrasjQL |
| new-ticket.inc.php, ticket-actions.inc.php | Skjemabehandling som lastes av tickets.php og ticket.php |
| setup.inc.php | Lager tabellene og demodataene |
| backup.inc.php, config.local.cnf | Sikkerhetskopi og gjenoppretting med `mysqldump` og `mysql`, og innloggingen de bruker |

includes/ og views/ er stengt for nettleseren med .htaccess (`Require all denied`). frontend/ er åpen, så nettleseren får hentet CSS, JS og bilder.

> **Sjekk:** .htaccess virker bare hvis Apache tillater det (`AllowOverride`). Åpne includes/functions.inc.php og views/header.inc.php under siden i XAMPP og bekreft at du får 403 på begge.

Diagrammer over dataflyten: [docs/architecture.md](docs/architecture.md).

### Database

12 InnoDB-tabeller med prefikset `swx_`, laget i includes/setup.inc.php. Tabellene følger tredje normalform.

| Tabell | Inneholder |
|---|---|
| `swx_brukere`, `swx_roller` | Brukerne, og en rolle per bruker (bruker, t1, t2, admin, bot) |
| `swx_spill`, `swx_bruker_spill` | Spillene med alias (r6, rl, dbd), og hvilke spill en bruker har valgt |
| `swx_feilkoder`, `swx_moduler`, `swx_krasj` | En rad fra en krasjrapport: `spill,feilkode,modul,sekunder_til_krasj` |
| `swx_kjente_krasj` | Løsningen for en kjent krasj (spill, feilkode og modul) |
| `swx_saker`, `swx_sak_ansvarlige`, `swx_innlegg` | Saken, kundestøtten som jobber med den, og innleggene i tråden |
| `swx_innboks` | Varsler til en bruker (`varsel`) og meldinger fra Kontakt oss (`henvendelse`) |

### Roller

`hasRole()` og `isStaff()` i security.inc.php sjekker rollen der handlingen skjer.

- **Bruker:** ser og svarer bare på egne saker, og kan gjenåpne en lukket sak.
- **T1 og T2:** ser alle saker, endrer status, prioritet, feilkode og ansvarlige, og kan låse en sak.
- **Admin:** det samme, og kan slette svar og sperre brukere.

### KrasjQL

Søkefeltet på tickets.php for kundestøtte. Med `TKT` åpner kommandoen den ene saken, uten filtrerer den listen.

```
SPILL r6 UNN C5     filtrerer på spill og feilkode
SPILL rl STS åpen   filtrerer på status
SPILL r6 TKT 1      åpner sak 1
```

`STS` tar åpen, behandles, eskalert eller lukket. Feilkoder og moduler må finnes i databasen fra før.

### Krasjrapport og bot

Ny sak tar en rad `spill,feilkode,modul,sekunder_til_krasj` eller et skjermbilde. Finnes spill, feilkode og modul i `swx_kjente_krasj`, svarer `spillkrasj` med løsningen og lukker saken. Filopplasting kommer i sprint 5.

### Sikkerhetskopi

Admin tar sikkerhetskopi fra **Profil**. `createBackup()` kjører `mysqldump` og skriver to filer i `C:\ProgramData\SpillKrasj\`, utenfor webroten, så nettleseren aldri kan hente dem:

| Fil | Innhold |
|---|---|
| `spillkrasj.sql` | Hele databasen som SQL |
| `spillkrasj.checksum` | Sjekksummen fra `CHECKSUM TABLE` for hver tabell |

Gjenoppretting: tøm databasen som i **Feilsøking**, åpne nettstedet og velg **Gjenopprett fra sikkerhetskopi**. `restoreBackup()` leser den samme filen inn med `mysql` og sammenligner sjekksummene.

`mysqldump` og `mysql` hentes fra PATH. Finnes de ikke der, brukes `C:\xampp\mysql\bin\`.

Hver sikkerhetskopi skriver over den forrige. 3-2-1-prinsippet (tre kopier, to medier, en utenfor huset) og planlagte oppgaver er ikke med, fordi det er utenfor omfanget av prosjektet.

### Sikkerhet

Hvert punkt viser til kategorien i [OWASP Top 10:2025](https://owasp.org/Top10/2025/).

- **CSRF:** engangskode i alle skjemaer (`csrfField()`). Hver side som tar imot POST kaller `checkCsrf()`, som sjekker med `hash_equals()` og kaster koden etterpå. OWASP A01:2025 Broken Access Control.
- **SQL-injection:** forberedte spørringer uten emulering (`PDO::ATTR_EMULATE_PREPARES => false`), `swx_`-prefiks, og en databasebruker uten `DROP`. OWASP A05:2025 Injection.
- **Passord:** Argon2id (`password_hash()`), og regler etter NIST SP 800-63B-4 (`passwordErrors()`). OWASP A04:2025 Cryptographic Failures og A07:2025 Authentication Failures.
- **Innlogging:** `session_regenerate_id(true)` mot sesjonsfiksering, HttpOnly og SameSite=Strict på sesjonscookien. Registrering og glemt passord gir samme svar uansett om e-posten finnes. `requireLogin()` leser `sperret` på hver side, så en sperret bruker kastes ut. Fem feil passord låser kontoen i 15 minutter, med samme feilmelding som ved feil passord. De åpne skjemaene stopper tomt User-Agent-felt og skjemaer som sendes på under 2 sekunder (`checkBot()`). OWASP A07:2025 Authentication Failures.
- **Tilbakestilling:** HMAC-signert lenke som utløper og slutter å virke når passordet endres, `SITE_URL` mot falske lenker, og `Referrer-Policy: no-referrer`. OWASP A07:2025 Authentication Failures.
- **Nøkkel og adresse:** `SECRET_KEY` og `SITE_URL` står i includes/config.local.inc.php. Adressen er fast, så et forfalsket Host-felt ikke kan endre lenkene. En ny nøkkel lages med `bin2hex(random_bytes(32))`. OWASP A02:2025 Security Misconfiguration.
- **XSS:** tekst fra brukere og data skrives ut med `escapeHtml()`. OWASP A05:2025 Injection.
- **Videresending:** `redirect()` sender 303 See Other etter POST (Post/Redirect/Get). Ingen egen OWASP-kategori.
- **Feil:** advarsler blir unntak, databasefeil logges med `error_log()`, og brukeren ser bare en generell feilmelding. OWASP A10:2025 Mishandling of Exceptional Conditions.
- **Logging av administratorhandlinger:** sperring, rolleendring og sikkerhetskopi skrives til `error.log` med `[SPERRET-BRUKER]`, `[ROLLE-ENDRING]` og `[SIKKERHETSKOPI]`, med hvem som gjorde det. OWASP A09:2025 Security Logging and Alerting Failures.
- **Sikkerhetskopi:** bare admin kan ta sikkerhetskopi. `CHECKSUM TABLE` kjøres før og etter `mysqldump`, og etter en gjenoppretting må tabellene ha de samme sjekksummene, ellers kastes `IntegrityException`. OWASP A08:2025 Software or Data Integrity Failures.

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

## Ressurser

- **Database:** `spillkrasj`, med brukeren `app_user` som bare har SELECT, INSERT, UPDATE, DELETE og CREATE på denne ene databasen. `backup_user` har SELECT for sikkerhetskopien, og CREATE og INSERT for gjenopprettingen.
- **Gjenstår:** [docs/GJENSTAR.md](docs/GJENSTAR.md).
- **3D-modeller (CC BY og CC BY-NC, Sketchfab):** `frontend/models/rainbow_six_siege_drone/`, `runescape_wizardhat/` og `dead_by_daylight_legion/`. Skaperne står nederst i heroen. Finnes ikke en modell, vises coverbildet i stedet.
- **Skrifter (Google Fonts):** Share Tech Mono, VT323 og JetBrains Mono.
