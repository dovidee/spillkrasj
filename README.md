<p align="center">
  <img alt="SpillKrasj" src="frontend/spillkrasj-logo.webp" width="480">
</p>

SpillKrasj er et ticketsystem hvor gamere kan laste opp .DMP-filer og skjermbilder for å feilsøke krasj i alle spill.

## Kjøre siden

**Krav:** XAMPP med PHP 8.4 eller nyere, fordi `mb_trim()` kom i 8.4. `mbstring` må være på (`mb_trim()`, `mb_strlen()`).

1. Legg mappen i `C:\xampp\htdocs\spillkrasj\`.
2. Lag `includes/config.local.inc.php` (ligger ikke i git):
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
3. **Ikke nødvendig for lokal utvikling, bare i produksjon:** skjul serverversjonen i `xampp/apache/conf/extra/httpd-default.conf`:
   ```
   ServerTokens Prod
   ServerSignature Off
   ```
   Med `ServerTokens Full` (standard) står det `Apache/2.4.58 (Win64) OpenSSL/3.1.3`. Etter endringen sier `Server`-headeren bare `Apache`, uten versjon. Filen brukes bare hvis `Include conf/extra/httpd-default.conf` i `httpd.conf` ikke har `#` foran.

   Skjul PHP-versjonen i `xampp/php/php.ini`:
   ```
   expose_php = Off
   ```
   Da forsvinner `X-Powered-By: PHP/8.4.27`. `ServerTokens` rører ikke denne headeren. Start Apache på nytt etterpå, PHP leser `php.ini` bare når Apache starter.

   Dette er herding som gjør det vanskeligere å finne kjente sårbarheter, men erstatter ikke oppdatert programvare.
4. Start Apache i XAMPP og åpne `http://localhost/spillkrasj/`.
5. Logg inn med `admin@spillkrasj.no` / `admin`.

**Tilbakestille passord:** be om ny lenke på `password-reset.php`. Lenken skrives til XAMPP sin `apache/logs/error.log` i stedet for å sendes på e-post, og varer i 60 sekunder. For å se alle dummy-e-poster (registrering og tilbakestilling), åpne PowerShell og skriv:
```powershell
Select-String -Path C:\xampp\apache\logs\error.log -Pattern "TEST-E-POST"
```
Åpne lenken i samme nettleser.

## Hvor ligger hva

PHP og frontend er skilt: `frontend/` har ingen PHP, bare CSS, JavaScript og bilder.

| Mappe | Inneholder | Filtype |
|---|---|---|
| `/` (rot) | Sidene man åpner i nettleseren, f.eks. `profile.php`. **Bare PHP**: leser skjemaet, sjekker det, husker det i `$_SESSION`, og tar til slutt med `views/header.inc.php`, `views/pages/<samme navn>.inc.php` og `views/footer.inc.php` | `.php` |
| `includes/` | Felles PHP for alle sidene: `setup.inc.php` (lastes først på hver side og lager objektene), `error-handling.inc.php` (gjør PHP-feil om til unntak og viser en generell feilside), `config.local.inc.php` (hemmelig nøkkel og `NETTSTED_URL`, ikke i git), `functions.inc.php` (konstanter, sikreTekst(), validering), `login-guard.inc.php` | `.inc.php` |
| `includes/classes/` | Tre klasser, en per fil: `Bruker` (user), `SakKilde` (ticket-source) og `Spillkatalog` (game-catalog) | `.lib.php` |
| `includes/data/` | Testdata til databasen kommer: bruker, tickets, spill, innboks | `.inc.php` |
| `views/` | PHP-filer som skriver ut HTML-en, med `<?= ?>`, `foreach` og `if` (som gangetabellen i kapittel 4): `header.inc.php`, `footer.inc.php`, `form-errors.inc.php`, `status-popup.inc.php`, `form-logo.inc.php`, `new-ticket-popup.inc.php` | `.inc.php` |
| `views/pages/` | HTML-en for hver side, samme navn som siden i roten | `.inc.php` |
| `frontend/` | **Ingen PHP.** `hero.html` (3D-heroen), `navbar-logo.html` (logoen), `css/`, `js/`, logo, favicon, `covers/` (spillbilder), `models/` (3D-modeller til heroen) | CSS, JS, bilder |

`includes/` og `views/` er stengt for nettleseren med `.htaccess` (`Require all denied`). `frontend/` er åpen, så nettleseren får hentet CSS, JS og bilder.

**Farger:** paletten i `palette.info` står som OKLCH øverst i `frontend/css/app.css`. Bright (gul/oransje) er hovedfargene, Opposite (rosa/fuchsia) brukes til feil og det som haster, Rare (grønn/lime) til det som gikk bra. Tailwind v4 bruker de samme OKLCH-verdiene i klasser som `text-yellow-400`.

**Klasser:** tre klasser for det som har data: `Bruker` (konto, passord og tilbakestillingslenke), `SakKilde` (saker) og `Spillkatalog` (spill). Objektene lages i `setup.inc.php` med testdataene fra `includes/data/`. `$_SESSION` brukes direkte, uten egne klasser rundt. I sprint 4 bytter vi testdataene med PDO-spørringer i de samme klassene.

**Spill:** Rainbow Six Siege, RuneLite og Dead by Daylight, fra `includes/data/games.inc.php`. Samme liste brukes ved registrering og i Ny ticket. Brukeren må ha minst ett spill.

**3D-modeller (CC BY, Sketchfab):** `frontend/models/rainbow_six_siege_drone/`, `runescape_wizardhat/` og `dead_by_daylight_-_demogorgon/`. Skaper og lisens står i `license.txt` i hver mappe. Finnes ikke en modell, vises coverbildet i stedet.

## Navngivning

Yes, you should keep English filenames when developing PHP applications, even if the application is built for a Norwegian audience or by a Norwegian team.

Database tables and columns should mirror your English PHP codebase to keep Object-Relational Mapping (ORM) clean.
- Feil: Table: brukere | Column: fornavn
- Table: users | Column: first_name

Hvorfor: når tabeller og kolonner heter det samme som klassene og egenskapene i PHP, kan ORM-en koble dem sammen uten egen oversettelse.

## Diagrammer

Kildene ligger i `diagrams/`.

### 1. En forespørsel

Hver side går i samme rekkefølge: oppsett, logikk og visning. Sesjonen startes og dataene lastes i oppsettet, før siden gjør noe.

```mermaid
---
config:
  flowchart:
    nodeSpacing: 25
    rankSpacing: 40
---
flowchart TB
    nettleser(["Nettleser"])

    subgraph siden["Siden i roten, f.eks. tickets.php"]
        direction TB

        subgraph oppsett["1. OPPSETT: includes/setup.inc.php"]
            direction LR
            feilhandtering["error-handling.inc.php<br/>advarsler blir unntak"]
            sesjonStart["session_start()<br/>HttpOnly-cookie"]
            filer["config.local, functions,<br/>de tre klassene"]
            objekter["$bruker, $sakKilde, $spillKatalog<br/>fra data/ og $_SESSION"]
            csrfSjekk{"POST: gyldig<br/>engangskode?"}
            nyKode["Ny engangskode<br/>$_SESSION['csrf']"]
            menyData["$loggetInn, $antallSaker"]
            feilhandtering --> sesjonStart --> filer --> objekter --> csrfSjekk
            csrfSjekk -->|"Ja, eller GET"| nyKode --> menyData
        end

        subgraph logikk["2. LOGIKK: resten av siden"]
            direction LR
            vakt{"login-guard.inc.php<br/>innlogget?"}
            skjema["SKJEMABEHANDLING<br/>hentTekst(), validering, $feil"]
            lagring["Lagre i $_SESSION<br/>header('Location: ...'), exit"]
            sidedata["SIDEDATA<br/>variabler til visningen"]
            vakt -->|"Ja, eller åpen side"| skjema
            skjema -->|"Ingen feil"| lagring
            skjema -->|"Feil, eller GET"| sidedata
        end

        subgraph visning["3. VISNING: views/"]
            direction LR
            header["header.inc.php"] --> sideMal["pages/tickets.inc.php<br/>sikreTekst() mot XSS"] --> footer["footer.inc.php"]
        end
    end

    nettleser -->|"forespørsel"| feilhandtering
    csrfSjekk -->|"Nei"| stopp["403 og exit"]
    menyData --> vakt
    vakt -->|"Nei"| tilLogin["login.php"]
    sidedata --> header
    footer -->|"ferdig HTML"| nettleser
    lagring -->|"ny GET (PRG)"| nettleser

    classDef ute fill:#FFD700,stroke:#333,stroke-width:2px,color:black
    classDef includes fill:#90EE90,stroke:#333,stroke-width:2px,color:darkgreen
    classDef rot fill:#87CEEB,stroke:#333,stroke-width:2px,color:darkblue
    classDef visningStil fill:#FFE4B5,stroke:#333,stroke-width:2px,color:black
    classDef laas fill:#FF6347,stroke:#8B0000,stroke-width:2px,color:white

    class nettleser ute
    class feilhandtering,sesjonStart,filer,objekter,csrfSjekk,nyKode,menyData includes
    class vakt,skjema,lagring,sidedata,tilLogin rot
    class header,sideMal,footer visningStil
    class stopp laas
```

### 2. De tre klassene

`Bruker`, `SakKilde` og `Spillkatalog` lages i `setup.inc.php` med testdataene. `Bruker` og `SakKilde` skriver endringer rett til `$_SESSION`.

```mermaid
---
config:
  flowchart:
    nodeSpacing: 25
    rankSpacing: 50
---
flowchart LR
    subgraph data["Testdata, sesjon og nøkkel"]
        brukerData["data/users.inc.php"]
        sakData["data/tickets.inc.php"]
        spillData["data/games.inc.php"]
        sesjon[("$_SESSION<br/>passord, spill, saker")]
        config["config.local.inc.php<br/>HEMMELIG_NOKKEL, NETTSTED_URL"]
    end

    setup["setup.inc.php<br/>new Bruker(...)<br/>new SakKilde(...)<br/>new Spillkatalog(...)"]

    subgraph klasser["includes/classes/: de tre klassene"]
        bruker["Bruker: user.lib.php<br/>brukernavn, epost, omMeg, rolle,<br/>opprettet, spillIder,<br/>private passordHashverdi<br/>harEpost(), erRiktigPassord(),<br/>byttPassord(), lagre(),<br/>lagLenke(), erGyldigLenke(),<br/>private lagHmac()"]
        sakKilde["SakKilde: ticket-source.lib.php<br/>private testSaker<br/>hentSaker(), tellUleste(),<br/>leggTilSak()"]
        spillkatalog["Spillkatalog: game-catalog.lib.php<br/>spill<br/>erValgbartSpill(), hentSpill()"]
    end

    sider["Sidene i roten<br/>bruker objektene direkte"]

    brukerData --> setup
    sakData --> setup
    spillData --> setup
    sesjon -->|"passord, spill"| setup
    setup --> bruker
    setup --> sakKilde
    setup --> spillkatalog
    bruker -->|"lagre()"| sesjon
    sakKilde -->|"leggTilSak()"| sesjon
    config -.->|"lagHmac(), lagLenke()"| bruker
    bruker --> sider
    sakKilde --> sider
    spillkatalog --> sider

    classDef lager fill:#E6E6FA,stroke:#333,stroke-width:2px,color:darkblue
    classDef includes fill:#90EE90,stroke:#333,stroke-width:2px,color:darkgreen
    classDef rot fill:#87CEEB,stroke:#333,stroke-width:2px,color:darkblue
    classDef hemmeligStil fill:#FF6347,stroke:#8B0000,stroke-width:2px,color:white

    class brukerData,sakData,spillData,sesjon lager
    class setup,bruker,sakKilde,spillkatalog includes
    class sider rot
    class config hemmeligStil
```

### 3. Sesjon og innlogging

Innloggingen er bare `$_SESSION['loggetInn']`. Ny sesjons-ID ved inn- og utlogging, ny CSRF-engangskode etter hver POST, og tilbakestillingslenken er signert med HMAC.

```mermaid
---
config:
  flowchart:
    nodeSpacing: 25
    rankSpacing: 40
---
flowchart TB
    subgraph sesjonBlokk["Sesjon: setup.inc.php på hver side"]
        direction LR
        start["session_start()<br/>HttpOnly: JavaScript kan ikke lese cookien"] --> sjekk{"POST: hash_equals()<br/>mot $_SESSION['csrf']?"}
        sjekk -->|"Nei"| nekt["403"]
        sjekk -->|"Ja, eller GET"| nyKode["Ny engangskode<br/>random_bytes(32), mot replay"]
        nyKode --> flagg["$loggetInn =<br/>isset($_SESSION['loggetInn'])"]
    end

    subgraph innloggingBlokk["Innlogging: login.php"]
        direction LR
        loginSkjema["POST e-post og passord"] --> sjekkBegge["harEpost() og erRiktigPassord()<br/>begge kjøres alltid (timing)"]
        sjekkBegge -->|"Feil"| feilmelding["Feil e-post eller passord"]
        sjekkBegge -->|"Riktig"| regenerer["session_regenerate_id(true)<br/>mot sesjonsfiksering"]
        regenerer --> settFlagg["$_SESSION['loggetInn'] = true"] --> forside["index.php"]
    end

    subgraph vaktBlokk["Låste sider: login-guard.inc.php"]
        direction LR
        vakt{"$loggetInn?"} -->|"Nei"| tilLogin["login.php"]
        vakt -->|"Ja"| laastSide["Siden vises"]
    end

    subgraph utloggingBlokk["Utlogging: logout.php, bare POST"]
        direction LR
        tomming["$_SESSION tømmes<br/>bare passord beholdes"] --> regenererUt["session_regenerate_id(true)"] --> loggetUt["login.php?loggetut=1"]
    end

    subgraph glemtBlokk["Glemt passord"]
        direction LR
        reset["password-reset.php<br/>samme svar uansett"] -->|"Bruker: lagLenke()"| errorLog["error.log<br/>HMAC-lenke, 60 sek"]
        errorLog --> nyttPassord["new-password.php<br/>Bruker: erGyldigLenke()"]
        nyttPassord -->|"byttPassord() Argon2id, lagre()"| endret["login.php?passord=endret"]
    end

    sesjonBlokk ~~~ innloggingBlokk ~~~ vaktBlokk ~~~ utloggingBlokk ~~~ glemtBlokk

    classDef includes fill:#90EE90,stroke:#333,stroke-width:2px,color:darkgreen
    classDef rot fill:#87CEEB,stroke:#333,stroke-width:2px,color:darkblue
    classDef lager fill:#E6E6FA,stroke:#333,stroke-width:2px,color:darkblue
    classDef ute fill:#FFD700,stroke:#333,stroke-width:2px,color:black
    classDef laas fill:#FF6347,stroke:#8B0000,stroke-width:2px,color:white

    class start,sjekk,nyKode,flagg,vakt includes
    class loginSkjema,sjekkBegge,feilmelding,regenerer,forside,tilLogin,laastSide,loggetUt,reset,nyttPassord,endret rot
    class settFlagg,tomming,regenererUt lager
    class errorLog ute
    class nekt laas
```

## Sprinter

| Sprint | Commit | Hva |
|---|---|---|
| 1 | [`c50ec0f`](https://github.com/dovidee/ticketsystem/commit/c50ec0f4d9727cab576addad4bf1b5157ba4871a) | Første grensesnitt: hovedside, tickets, innboks og profil med testdata |
| 1 | [`1ef2675`](https://github.com/dovidee/ticketsystem/commit/1ef2675e75022846c13f3a615eabe2fb90f204bd) | README og slagord på hovedsiden ([PR #2](https://github.com/dovidee/ticketsystem/pull/2)) |
| 1 | [`e1a6a08`](https://github.com/dovidee/ticketsystem/commit/e1a6a083ceac9def1d7a08e2e4c629bbef62e3ca) | Logo og favicon i `assets/`<br>Header og footer lastes med `require` fra `includes/`, testdata flyttet dit<br>`escape()` med `htmlspecialchars` i `funksjoner.php` for all utskrift ([PR #3](https://github.com/dovidee/ticketsystem/pull/3)) |
| 1 | [`1e86930`](https://github.com/dovidee/ticketsystem/commit/1e86930c00ad7a68f4b370f1123aef85c5147787) | Logo i README, sentrert |
| 2 | [`af80769`](https://github.com/dovidee/ticketsystem/commit/af80769cc4735b26baa6ad1c02b8fc2f12dcf958) | Midlertidig innlogging med cookie, registrering, tilbakestill passord og logg ut<br>Sider som krever innlogging sender deg til login<br>Profil med faner og valg av favorittspill (`data/spill.json`)<br>Kontaktskjema, henvendelser i innboksen for admin og support<br>Vilkår for bruk på norsk og engelsk<br>Nytt design på tickets og innboks ([PR #4](https://github.com/dovidee/ticketsystem/pull/4)) |
| 2 | [`6979678`](https://github.com/dovidee/ticketsystem/commit/6979678153155ba6adb8c274689a244ae9d5c505) | Fast include-rekkefølge, så redirect alltid virker<br>Duplikater fjernet: `riktigPassord()`, felles meldingsboks og skjemalogo<br>Validering og makslengde på alle skjemafelt |
| 2 | *neste commit* | Nytt mørkt design med fargene fra `palette.info` i OKLCH, ny logo, favicon og 3D-hero på hovedsiden<br>Ren PHP i roten og `includes/`, HTML-en i `visning/`, CSS, JavaScript, bilder, `hero.html` og `navbar-logo.html` i `frontend/` (ingen PHP der)<br>Innlogging, ny ticket, henvendelser og favorittspill i `$_SESSION`, cookien og JSON-filene er fjernet<br>CSRF-token på alle skjemaer<br>Spillene er Rainbow Six Siege, RuneLite, Dead by Daylight og GTA 6 (låst til den er ute), minst ett spill<br>Lange meldinger i innboksen holder seg inne i boksen, Personvern markeres i menyen<br>3D-modellene krympet fra 55 MB til 2,7 MB |
| 2 | *neste commit* | Passord lagres som Argon2id-hash (`password_hash()`, `password_verify()`), standardpassordet er fjernet<br>Passordregler etter NIST SP 800-63B-4: minst 15 tegn, maks 128 bytes, ingen krav om spesialtegn, blokkerer passord med e-posten eller "spillkrasj"<br>Registrering gir samme svar uansett om e-posten finnes (mot user enumeration)<br>Innlogging sjekker alltid passordet, så svartiden ikke avslører om e-posten finnes, og e-post sammenlignes uten store og små bokstaver<br>Nytt passord fra profilsiden lagres nå<br>Kontaktskjemaet viser egne feilmeldinger og beholder teksten, bruker Post/Redirect/Get, og innloggede sender alltid fra sin egen e-post<br>Tilbakestill passord med HMAC-signert lenke: utløper, slutter å virke når passordet endres, fast `BASE_URL` mot Host header injection, `Referrer-Policy: no-referrer`. Lenken skrives til `error.log` i stedet for e-post<br>`session_regenerate_id(true)` ved innlogging og utlogging, utlogging tømmer sesjonen<br>HttpOnly på sesjonscookien<br>`gyldigCsrf()` gjør CSRF-sjekken lettere å lese<br>E-post sammenlignes uten store og små bokstaver ved registrering<br>Typer på alle funksjoner i `funksjoner.php`<br>`INFO.md` slått sammen med README |

> **Sjekk:** `.htaccess` virker bare hvis Apache tillater det (`AllowOverride`). Åpne `includes/functions.inc.php` og `views/header.inc.php` under siden i XAMPP og bekreft at du får 403 på begge.

## Plan: krasjrapporter

**Spill:** RuneLite og Rainbow Six Siege, med 6 kjente feilkoder til sammen.

**Syntetiske data:** vi bruker syntetiske data i stedet for ekte minidumper, og appen leser aldri `.dmp`-filer. I ekte systemer gjør et eget verktøy utenfor nettsiden dumpen om til lesbar tekst (for eksempel `minidump_stackwalk` i Breakpad), og nettsiden leser bare resultatet. Vi skriver disse rapportene selv.

1. **Utenfor appen:** en syntetisk krasjrapport som CSV:
   ```
   spill,feilkode,modul,sekunder_til_krasj
   runelite,0xC0000005,jvm.dll,42
   ```
2. **Sprint 4:** en tabell med kjente feil (spill, feilkode, løsning), og status og nivå på saker (lukket, gjenåpnet, eskalert).
3. **Sprint 5:** brukeren laster opp CSV-en i Ny ticket. PHP leser den med `fgetcsv()` og sjekker hvert felt: kjent spill, feilkode som `0x` og 8 heksadesimale tegn, og sekunder som tall.
   - **Treff på spill og feilkode:** saken lukkes automatisk med løsningen, og brukeren kan åpne den igjen.
   - **Ingen treff:** saken eskaleres.
   - Hendelsene logges, og brukeren får e-post.

Oppslaget ligger i en funksjon eller metode, så det er lett å forklare og endre.

## Gjenstår

- [x] Hashede passord (`password_hash()`), og fjerne `$standardPassord`
- [x] session_regenerate_id(true); for sesjonsfiksering, legg til etter login
- [ ] Database (sprint 4): tickets, henvendelser, favorittspill og nytt passord huskes bare i `$_SESSION` til nettleseren lukkes. Kontoer og profil lagres ikke
- [ ] Database: bruk `DATETIME`, ikke `TIMESTAMP`, for datoer som `opprettet`. `TIMESTAMP` slutter 2038-01-19 03:14:07 UTC (år 2038-problemet)
- [ ] Database: `UNIQUE` på `epost` og en `_ci`-collation, så den ikke skiller mellom store og små bokstaver
- [ ] Database: lagre bare feltene vi forventer, ett og ett, aldri hele `$_POST` (mass assignment, f.eks. `admin=1` lagt til i forespørselen)
- [ ] Aldri `unserialize()` på input fra brukeren, bruk `json_decode()` (object injection)
- [ ] Ekte e-post for tilbakestilling av passord (lenken skrives til `error.log` nå)
- [ ] Sette utløpstiden på tilbakestillingslenken tilbake til 15 minutter (`900`, er `60` for testing)
- [x] Innlogging sammenligner e-post med `===`, så store og små bokstaver teller
- [ ] Secure og SameSite på sesjonscookien når siden kjører på HTTPS
- [ ] Grense på antall henvendelser (spam)
- [ ] Opplasting av .dmp og skjermbilder i Ny ticket
- [ ] Lagre profil (e-post, bio) og varslingsvalg (nytt passord fra profilsiden lagres nå i `$_SESSION`)
- [ ] Logge ut andre sesjoner når passordet endres eller tilbakestilles (`profile.php`, `new-password.php`). Nå overlever de passordbyttet
- [ ] Gode programmeringsvaner fra kapittel 7 (kommentarer, PHPDoc, omdøping, tester, feilhåndtering osv.)
- [x] Legge til klasser
- [ ] Sjekke for redundans osv.
