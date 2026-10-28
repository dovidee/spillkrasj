<p align="center">
  <img alt="SpillKrasj" src="frontend/spillkrasj-logo.webp" width="480">
</p>

SpillKrasj er et ticketsystem hvor gamere kan laste opp .DMP-filer og skjermbilder for å feilsøke krasj i alle spill.

## Kjøre siden

**Krav:** XAMPP med PHP 8.4 eller nyere. Property hooks og `private(set)` i `includes/classes/` krever 8.4, og eldre versjoner gir en syntaksfeil. `mbstring` må være på (`mb_trim()`, `mb_strlen()`).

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
| `includes/classes/` | En klasse per fil: `Bruker` (user), `Innlogging` (auth), `Csrf`, `Spillkatalog` (game-catalog), `Tilbakestillingslenke` (reset-link), grensesnittene `BrukerKilde` og `SakKilde` (user-source, ticket-source) og testklassene `TestBrukerKilde` og `TestSakKilde` | `.lib.php` |
| `includes/data/` | Testdata til databasen kommer: bruker, tickets, spill, innboks, vilkårtekst | `.inc.php` |
| `views/` | PHP-filer som skriver ut HTML-en, med `<?= ?>`, `foreach` og `if` (som gangetabellen i kapittel 4): `header.inc.php`, `footer.inc.php`, `error-messages.inc.php`, `toast.inc.php`, `form-logo.inc.php`, `new-ticket-modal.inc.php` | `.inc.php` |
| `views/pages/` | HTML-en for hver side, samme navn som siden i roten | `.inc.php` |
| `frontend/` | **Ingen PHP.** `hero.html` (3D-heroen), `navbar-logo.html` (logoen), `css/`, `js/`, logo, favicon, `covers/` (spillbilder), `models/` (3D-modeller til heroen) | CSS, JS, bilder |

`includes/` og `views/` er stengt for nettleseren med `.htaccess` (`Require all denied`). `frontend/` er åpen, så nettleseren får hentet CSS, JS og bilder.

**Farger:** paletten i `palette.info` står som OKLCH øverst i `frontend/css/app.css`. Bright (gul/oransje) er hovedfargene, Opposite (rosa/fuchsia) brukes til feil og det som haster, Rare (grønn/lime) til det som gikk bra. Tailwind v4 bruker de samme OKLCH-verdiene i klasser som `text-yellow-400`.

**Klasser:** objektene lages bare i `setup.inc.php` og får dataene gjennom konstruktøren, ingen `global`. Sidene bruker grensesnittene `BrukerKilde` og `SakKilde`, ikke testklassene direkte. I sprint 4 lager vi PDO-klasser som følger de samme grensesnittene, og bare linjene under `OBJEKTER` i `setup.inc.php` må endres (SOLID: ett ansvar per klasse, utvidbart uten å endre sidene, utbyttbare klasser, små grensesnitt, avhengig av grensesnitt og ikke av lagringen).

**Spill:** Rainbow Six Siege, RuneLite, Dead by Daylight og GTA 6, fra `includes/data/games.inc.php`. Samme liste brukes ved registrering og i Ny ticket. GTA 6 vises, men kan ikke velges før det er utgitt. Brukeren må ha minst ett spill.

**3D-modeller (CC BY, Sketchfab):** `frontend/models/rainbow_six_siege_drone/`, `runescape_wizardhat/`, `lucia/` og `dead_by_daylight_-_demogorgon/`. Skaper og lisens står i `license.txt` i hver mappe. Finnes ikke en modell, vises coverbildet i stedet.

## Navngivning

Yes, you should keep English filenames when developing PHP applications, even if the application is built for a Norwegian audience or by a Norwegian team.

Database tables and columns should mirror your English PHP codebase to keep Object-Relational Mapping (ORM) clean.
- Feil: Table: brukere | Column: fornavn
- Table: users | Column: first_name

Hvorfor: når tabeller og kolonner heter det samme som klassene og egenskapene i PHP, kan ORM-en koble dem sammen uten egen oversettelse.

## Diagrammer

Kildene ligger i `diagrams/`.

### 1. Hele systemet

Brukeren ser bare nettleseren, PHP-koden på serveren gjør jobben, og alt lagres i testdata og sesjonen. Innlogging sjekker hvem du er, og låste sider sjekker hva du får lov til.

```mermaid
---
config:
  flowchart:
    nodeSpacing: 25
    rankSpacing: 45
---
flowchart LR
    subgraph frontend["🖥️ FRONTEND: nettleseren"]
        gamer(["👤 Gamer"])
        html["HTML, CSS og JS<br/>app.js viser toast og modal"]
    end

    subgraph backend["⚙️ BACKEND: PHP på Apache (XAMPP)"]
        subgraph inngang["🚪 Inngang"]
            apache["Apache<br/>ServerTokens Prod"]
            htaccess["🔒 .htaccess<br/>includes/ og views/ gir 403"]
            oppsett["setup.inc.php, lastes av alle sider<br/>error-handling, session_start (HttpOnly)<br/>lager objektene"]
        end

        subgraph sikkerhet["🔐 Sikkerhet: includes/"]
            csrf["CSRF: csrf.lib.php<br/>lagFelt(), erGyldigEngangskode()<br/>hash_equals (timing), engangs (replay)"]
            authn["Autentisering: user.lib.php, auth.lib.php<br/>erRiktigPassord() Argon2id<br/>loggInn() regenerate_id (fixation)"]
            authz["Autorisering<br/>login-guard.inc.php: innlogget?<br/>inbox.php: admin eller kundestøtte?"]
            hmac["Reset-lenke: reset-link.lib.php<br/>lagLenke(), erGyldigLenke()<br/>🔐 config.local.inc.php"]
        end

        subgraph konto["👤 Konto"]
            registrer["registration.php<br/>erSvaktPassord(), samme svar"]
            login["login.php"]
            loggut["logout.php<br/>loggUt()"]
        end

        subgraph forside["🏠 Forside, profil og spill"]
            index["index.php<br/>saker, antallUleste"]
            profil["profile.php<br/>nytt passord, fjern spill"]
            velgspill["game-selection.php<br/>filtrerGyldigeSpillIder()"]
        end

        subgraph ticketBlokk["🎫 Ticket, kontakt og vilkår"]
            tickets["tickets.php<br/>erValgbartSpill(), PRG"]
            kontakt["contact.php<br/>confirmation.php (PRG)"]
            innboks["inbox.php"]
            vilkar["terms.php"]
        end

        subgraph glemt["🔁 Glemt passord"]
            reset["password-reset.php"]
            nytt["new-password.php<br/>no-referrer, hash_equals"]
        end

        subgraph visning["🎨 views/: maler"]
            maler["header, sider, footer<br/>require til slutt fra alle sider<br/>sikreTekst() (XSS)"]
        end
    end

    subgraph database["💾 DATABASE: midlertidig lagring"]
        kilder["classes/: TestBrukerKilde, TestSakKilde<br/>følger BrukerKilde og SakKilde"]
        dataFiler["includes/data/<br/>users (Argon2id), games,<br/>tickets, messages, terms"]
        sesjon[("$_SESSION<br/>loggetInn, csrf, spill,<br/>saker, henvendelser, passord")]
        errorLog["📝 error.log<br/>dummy e-post"]
        fremtid["Sprint 4: MySQL<br/>DATETIME, prepared statements"]
    end

    gamer -->|"forespørsel"| apache
    apache -.->|"direkte tilgang"| htaccess
    apache --> konto
    apache --> forside
    apache --> ticketBlokk
    apache --> glemt
    oppsett -->|"hver POST"| csrf
    konto --> authn
    forside --> authz
    ticketBlokk --> authz
    glemt --> hmac
    authn --> kilder
    ticketBlokk --> kilder
    kilder --> dataFiler
    kilder --> sesjon
    sikkerhet --> sesjon
    hmac --> errorLog
    kilder -.->|"erstattes av PDO-klasser"| fremtid
    maler -->|"ferdig HTML"| html
    html --> gamer

    classDef ute fill:#FFD700,stroke:#333,stroke-width:2px,color:black
    classDef rot fill:#87CEEB,stroke:#333,stroke-width:2px,color:darkblue
    classDef includes fill:#90EE90,stroke:#333,stroke-width:2px,color:darkgreen
    classDef laas fill:#FF6347,stroke:#8B0000,stroke-width:2px,color:white
    classDef lager fill:#E6E6FA,stroke:#333,stroke-width:2px,color:darkblue
    classDef visningStil fill:#FFE4B5,stroke:#333,stroke-width:2px,color:black
    classDef fremtidStil fill:#F5F5F5,stroke:#999,stroke-width:1px,stroke-dasharray:4 3,color:#333

    class gamer,html,apache,errorLog ute
    class registrer,login,loggut,index,profil,velgspill,tickets,kontakt,innboks,vilkar,reset,nytt rot
    class oppsett,csrf,authn,authz,hmac includes
    class htaccess laas
    class kilder,dataFiler,sesjon lager
    class maler visningStil
    class fremtid fremtidStil
```

### 2. Oversikt

Hver side starter med `setup.inc.php` og slutter med `views/`. Brukeren kan aldri åpne `includes/` eller `views/` direkte, de er låst med `.htaccess`.

```mermaid
---
config:
  flowchart:
    nodeSpacing: 25
    rankSpacing: 40
---
flowchart LR
    gamer(["👤 Gamer"])

    subgraph roten["🌐 Apache: roten /*.php"]
        apneSider["Åpne sider<br/>login, registration, logout, contact,<br/>confirmation, password-reset,<br/>new-password, terms"]
        laasteSider["Låste sider<br/>index, tickets, inbox,<br/>profile, game-selection"]
    end

    subgraph includesBlokk["⚙️ includes/ 🔒 .htaccess"]
        oppsett["setup.inc.php<br/>session_start (HttpOnly), CSRF"]
        config["🔐 config.local.inc.php<br/>HEMMELIG_NOKKEL, NETTSTED_URL"]
        feil["error-handling.inc.php<br/>ErrorException, generell feilside"]
        funksjoner["functions.inc.php<br/>sikreTekst(), validering, visning"]
        klasser["classes/*.lib.php<br/>Bruker, Innlogging, Csrf, Spillkatalog,<br/>Tilbakestillingslenke, BrukerKilde, SakKilde"]
        krev["login-guard.inc.php"]
    end

    subgraph lagring["💾 Lagring"]
        dataFiler["includes/data/<br/>users, games, tickets,<br/>messages, terms"]
        sesjon[("$_SESSION")]
    end

    subgraph visningBlokk["🎨 views/ 🔒 .htaccess"]
        header["header.inc.php<br/>markerGjeldendeSide(), logo, hero"]
        sider["pages/*.inc.php<br/>error-messages, form-logo"]
        footer["footer.inc.php<br/>toast.inc.php, new-ticket-modal.inc.php"]
    end

    gamer -->|"forespørsel"| roten
    roten -->|"require_once"| oppsett
    oppsett --> feil
    oppsett --> config
    oppsett --> funksjoner
    oppsett --> klasser
    klasser --> lagring
    laasteSider -->|"require"| krev
    roten -->|"require til slutt"| header
    header --> sider --> footer
    footer -->|"sikreTekst() (XSS)"| gamer

    classDef ute fill:#FFD700,stroke:#333,stroke-width:2px,color:black
    classDef rot fill:#87CEEB,stroke:#333,stroke-width:2px,color:darkblue
    classDef includes fill:#90EE90,stroke:#333,stroke-width:2px,color:darkgreen
    classDef hemmeligStil fill:#FF6347,stroke:#8B0000,stroke-width:2px,color:white
    classDef lager fill:#E6E6FA,stroke:#333,stroke-width:2px,color:darkblue
    classDef visningStil fill:#FFE4B5,stroke:#333,stroke-width:2px,color:black

    class gamer ute
    class apneSider,laasteSider rot
    class oppsett,feil,funksjoner,klasser,krev includes
    class config hemmeligStil
    class dataFiler,sesjon lager
    class header,sider,footer visningStil
```

### 3. Konto

Brukeren registrerer seg, logger inn og logger ut. Passordet sjekkes med Argon2id, og man får ny sesjons-ID hver gang man logger inn.

```mermaid
---
config:
  flowchart:
    nodeSpacing: 25
    rankSpacing: 40
---
flowchart TB
    subgraph registrering["📝 Registrering: registration.php"]
        direction LR
        registrer["registration.php<br/>hentTekst(), erGyldigEpost()"] -->|"1"| svakt["functions.inc.php: erSvaktPassord()<br/>PASSORD_MIN 15 (NIST)"]
        svakt -->|"2"| iBruk["TestBrukerKilde: erEpostIBruk()<br/>harEpost(), strtolower()"]
        iBruk -->|"3. Samme svar (enumeration)"| errorLog["📝 error.log<br/>dummy e-post"]
    end

    subgraph innlogging["🔑 Innlogging: login.php"]
        direction LR
        krev["login-guard.inc.php<br/>ikke innlogget"] -->|"1"| login["login.php"]
        login -->|"2. POST"| csrf["setup.inc.php: erGyldigEngangskode()<br/>hash_equals (timing)<br/>ny engangskode (replay)"]
        csrf -->|"3"| riktig["Bruker: erRiktigPassord()<br/>Argon2id, alltid (timing)"]
        riktig -->|"4"| hent["TestBrukerKilde: passordHashverdi<br/>$_SESSION, ellers users.inc.php"]
        hent -->|"5. Riktig"| loggInn["Innlogging: loggInn()<br/>regenerate_id (fixation)"]
        loggInn -->|"6"| index["index.php"]
    end

    subgraph utlogging["🚪 Utlogging: logout.php"]
        direction LR
        loggutModal["views/logout-modal.inc.php<br/>Er du sikker?, Csrf: lagFelt()"] -->|"1. POST"| loggut["logout.php<br/>GET går til index.php"]
        loggut -->|"2"| csrfUt["setup.inc.php: erGyldigEngangskode()<br/>logout CSRF"]
        csrfUt -->|"3"| loggUtFn["Innlogging: loggUt()<br/>tømmer, beholder nytt passord"]
        loggUtFn -->|"4"| loginUt["login.php?loggetut=1<br/>lagStatusmelding()"]
    end

    registrering ~~~ innlogging ~~~ utlogging

    classDef rot fill:#87CEEB,stroke:#333,stroke-width:2px,color:darkblue
    classDef includes fill:#90EE90,stroke:#333,stroke-width:2px,color:darkgreen
    classDef ute fill:#FFD700,stroke:#333,stroke-width:2px,color:black
    classDef visningStil fill:#FFE4B5,stroke:#333,stroke-width:2px,color:black

    class registrer,login,index,loggut,loginUt rot
    class svakt,iBruk,krev,csrf,riktig,hent,loggInn,csrfUt,loggUtFn includes
    class errorLog ute
    class loggutModal visningStil
```

### 4. Forside, profil og spill

Forsiden viser de siste ticketene og spillene dine. Du kan bare velge spill som er ute, og nytt passord fra profilen lagres i sesjonen.

```mermaid
---
config:
  flowchart:
    nodeSpacing: 25
    rankSpacing: 40
---
flowchart TB
    subgraph forside["🏠 Forsiden: index.php (låst)"]
        direction LR
        index["index.php"] -->|"1"| hentT["TestSakKilde: saker<br/>siste 2 med array_slice()"]
        hentT -->|"2"| uleste["TestSakKilde: antallUleste<br/>X trenger oppmerksomhet"]
        uleste -->|"3"| brukerSpill["Spillkatalog: hentSpill()<br/>implode() spillnavn"]
        brukerSpill -->|"4"| forsideVisning["views/pages/index.inc.php<br/>hentMerkeKlasse(), sikreTekst()"]
    end

    subgraph velg["🎮 Velg spill: game-selection.php (låst)"]
        direction LR
        velgspill["game-selection.php<br/>Bruker: spillIder"] -->|"1. POST spill[]"| gyldige["Spillkatalog: filtrerGyldigeSpillIder()<br/>erValgbartSpill(), is_string"]
        gyldige -->|"2"| ikkeUtgitt["erValgbartSpill() for hvert spill<br/>GTA 6 gir feil"]
        ikkeUtgitt -->|"3. Minst ett"| sesjonSpill[("lagreBruker()<br/>$_SESSION['spill']")]
        sesjonSpill -->|"4. Redirect"| profilLagret["profile.php?spill=lagret<br/>lagStatusmelding()"]
    end

    subgraph profil["👤 Profil: profile.php (låst)"]
        direction LR
        profilSide["profile.php<br/>faner med markerGjeldendeSide()"] -->|"passord"| profilPassord["erRiktigPassord(), byttPassord()<br/>erSvaktPassord(), Argon2id"]
        profilPassord --> sesjonPassord[("lagreBruker()<br/>$_SESSION['passord']")]
        profilSide -->|"fjern spill"| fjern["Bruker: spillIder<br/>minst ett igjen"]
        profilSide -->|"profil, varsler"| ikkeLagret["erGyldigEpost(), OM_MEG_MAKS<br/>lagres ikke ennå"]
    end

    forside ~~~ velg ~~~ profil

    classDef rot fill:#87CEEB,stroke:#333,stroke-width:2px,color:darkblue
    classDef includes fill:#90EE90,stroke:#333,stroke-width:2px,color:darkgreen
    classDef lager fill:#E6E6FA,stroke:#333,stroke-width:2px,color:darkblue
    classDef visningStil fill:#FFE4B5,stroke:#333,stroke-width:2px,color:black

    class index,velgspill,profilSide,profilLagret rot
    class hentT,uleste,brukerSpill,gyldige,ikkeUtgitt,profilPassord,fjern,ikkeLagret includes
    class sesjonSpill,sesjonPassord lager
    class forsideVisning visningStil
```

### 5. Ticket, kontakt og vilkår

Brukeren sender en ticket, og den dukker opp i listen. Hvem som helst kan bruke kontaktskjemaet, men bare admin og kundestøtte ser innboksen.

```mermaid
---
config:
  flowchart:
    nodeSpacing: 25
    rankSpacing: 40
---
flowchart TB
    subgraph ticket["🎫 Ny ticket: tickets.php (låst)"]
        direction LR
        modal["views/new-ticket-modal.inc.php<br/>Csrf: lagFelt() (replay)"] -->|"1. POST"| tickets["tickets.php<br/>hentTekst(), erValgbartSpill()<br/>TITTEL_MAKS, MELDING_MAKS"]
        tickets -->|"2. Lagres"| sesjonT[("TestSakKilde: leggTilSak()<br/>$_SESSION['saker']")]
        sesjonT -->|"3. Redirect ?ny=lagret (PRG)"| hentT["TestSakKilde: saker<br/>+ tickets.inc.php, nyeste først"]
        hentT -->|"4"| liste["views/pages/tickets.inc.php<br/>hentMerkeKlasse(), sikreTekst(), lagStatusmelding()"]
    end

    subgraph kontakt["✉️ Kontakt: contact.php (åpen)"]
        direction LR
        kontaktSide["contact.php<br/>erGyldigEpost(), EMNE_MAKS<br/>egen e-post hvis innlogget"] -->|"1. Lagres"| sesjonH[("$_SESSION['henvendelser']")]
        sesjonH -->|"2. Redirect (PRG)"| godkjent["confirmation.php<br/>toast: Melding sendt"]
        godkjent -.->|"3. Leses av"| innboks["inbox.php<br/>bare admin og kundestøtte<br/>+ messages.inc.php"]
    end

    subgraph vilkar["📜 Vilkår: terms.php (åpen)"]
        direction LR
        vilkarSide["terms.php<br/>hentTekst(), språk: no eller en"] --> vilkarData["includes/data/terms.inc.php"]
    end

    ticket ~~~ kontakt ~~~ vilkar

    classDef rot fill:#87CEEB,stroke:#333,stroke-width:2px,color:darkblue
    classDef includes fill:#90EE90,stroke:#333,stroke-width:2px,color:darkgreen
    classDef lager fill:#E6E6FA,stroke:#333,stroke-width:2px,color:darkblue
    classDef visningStil fill:#FFE4B5,stroke:#333,stroke-width:2px,color:black

    class tickets,kontaktSide,godkjent,innboks,vilkarSide rot
    class hentT includes
    class sesjonT,sesjonH,vilkarData lager
    class modal,liste visningStil
```

### 6. Glemt passord

Brukeren glemmer passordet og får en signert lenke, som havner i `error.log` i stedet for på e-post. Lenken virker bare en gang og bare en kort stund, og det nye passordet lagres i sesjonen.

```mermaid
---
config:
  flowchart:
    nodeSpacing: 25
    rankSpacing: 40
---
flowchart LR
    subgraph roten["🌐 Roten (åpne sider)"]
        reset["password-reset.php<br/>erGyldigEpost()<br/>samme toast uansett"]
        nyttPassord["new-password.php<br/>no-referrer<br/>erGyldigLenke(), hash_equals"]
        login["login.php?passord=endret<br/>lagStatusmelding()"]
    end

    subgraph includesBlokk["⚙️ includes/"]
        hent["Bruker: passordHashverdi<br/>fra TestBrukerKilde"]
        hmac["Tilbakestillingslenke: lagLenke()<br/>lagHmac(), json_encode, sha256"]
        config["🔐 config.local.inc.php<br/>HEMMELIG_NOKKEL, NETTSTED_URL"]
        svakt["functions.inc.php: erSvaktPassord()<br/>PASSORD_MIN 15"]
    end

    errorLog["📝 error.log<br/>signert lenke"]
    sesjon[("byttPassord(), lagreBruker()<br/>$_SESSION['passord'], Argon2id")]

    reset -->|"1. Riktig e-post"| hmac
    hent -.-> hmac
    config -.-> hmac
    hmac -->|"2. Lenke med NETTSTED_URL"| errorLog
    errorLog -->|"3. Åpnes"| nyttPassord
    nyttPassord -->|"4. Nytt passord"| svakt
    svakt -->|"5. Lagres"| sesjon
    sesjon -->|"6. Redirect"| login

    classDef rot fill:#87CEEB,stroke:#333,stroke-width:2px,color:darkblue
    classDef includes fill:#90EE90,stroke:#333,stroke-width:2px,color:darkgreen
    classDef hemmeligStil fill:#FF6347,stroke:#8B0000,stroke-width:2px,color:white
    classDef lager fill:#E6E6FA,stroke:#333,stroke-width:2px,color:darkblue
    classDef ute fill:#FFD700,stroke:#333,stroke-width:2px,color:black

    class reset,nyttPassord,login rot
    class hent,hmac,svakt includes
    class config hemmeligStil
    class sesjon lager
    class errorLog ute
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
