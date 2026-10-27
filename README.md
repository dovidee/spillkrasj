<p align="center">
  <img alt="SpillKrasj" src="frontend/spillkrasj-logo.webp" width="480">
</p>

SpillKrasj er et ticketsystem hvor gamere kan laste opp .DMP-filer og skjermbilder for å feilsøke krasj i alle spill.

## Kjøre siden

1. Legg mappen i `C:\xampp\htdocs\spillkrasj\`.
2. Lag `includes/config.local.php` (ligger ikke i git):
   ```php
   <?php
   // ALDRI I GIT: Random 256-bit nøkkel som signerer reset linken med HMAC. Alle som har denne kan forge lenker.
   const HEMMELIG_NOKKEL = 'lim inn 64 tegn fra bin2hex(random_bytes(32))';
   // Host header injeksjon kan la en angriper manipulere serverens logikk ved å generere falske lenker.
   // Dette kan føre til passord reset forgiftning, kan bruke "Host: evil.no" til å få lenken.
   // BASE_URL beskytter mot dette.
   const BASE_URL = 'http://localhost/spillkrasj/';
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
   Da forsvinner `X-Powered-By: PHP/8.2.12`. `ServerTokens` rører ikke denne headeren. Start Apache på nytt etterpå, PHP leser `php.ini` bare når Apache starter.

   Dette er herding som gjør det vanskeligere å finne kjente sårbarheter, men erstatter ikke oppdatert programvare.
4. Start Apache i XAMPP og åpne `http://localhost/spillkrasj/`.
5. Logg inn med `admin@spillkrasj.no` / `admin`.

**Tilbakestille passord:** be om ny lenke på `tilbakestillpassord.php`. Lenken skrives til XAMPP sin `apache/logs/error.log` i stedet for å sendes på e-post, og varer i 60 sekunder. For å se alle dummy-e-poster (registrering og tilbakestilling), åpne PowerShell og skriv:
```powershell
Select-String -Path C:\xampp\apache\logs\error.log -Pattern "DUMMY E-POST"
```
Åpne lenken i samme nettleser.

## Hvor ligger hva

PHP og frontend er skilt: `frontend/` har ingen PHP, bare CSS, JavaScript og bilder.

| Mappe | Inneholder | Filtype |
|---|---|---|
| `/` (rot) | Sidene man åpner i nettleseren, f.eks. `profil.php`. **Bare PHP**: leser skjemaet, sjekker det, husker det i `$_SESSION`, og tar til slutt med `visning/header.php`, `visning/sider/<samme navn>.php` og `visning/footer.php` | `.php` |
| `includes/` | Felles PHP for alle sidene: `oppsett.php` (lastes først på hver side), `config.local.php` (hemmelig nøkkel og `BASE_URL`, ikke i git), `funksjoner.php` (konstanter, escape, CSRF, validering), `auth.php` (innlogging, Argon2id, HMAC-lenke for nytt passord), `krev-innlogging.php` | `.php` |
| `includes/data/` | Testdata til databasen kommer: bruker, tickets, spill, innboks, vilkårtekst | `.php` |
| `visning/` | PHP-filer som skriver ut HTML-en, med `<?= ?>`, `foreach` og `if` (som gangetabellen i kapittel 4): `header.php`, `footer.php`, `feilmeldinger.php`, `toast.php`, `skjema-logo.php`, `ny-ticket-modal.php` | `.php` |
| `visning/sider/` | HTML-en for hver side, samme navn som siden i roten | `.php` |
| `frontend/` | **Ingen PHP.** `hero.html` (3D-heroen), `navbar-logo.html` (logoen), `css/`, `js/`, logo, favicon, `covers/` (spillbilder), `models/` (3D-modeller til heroen) | CSS, JS, bilder |

`includes/` og `visning/` er stengt for nettleseren med `.htaccess` (`Require all denied`). `frontend/` er åpen, så nettleseren får hentet CSS, JS og bilder.

**Farger:** paletten i `palette.info` står som OKLCH øverst i `frontend/css/app.css`. Bright (gul/oransje) er hovedfargene, Opposite (rosa/fuchsia) brukes til feil og det som haster, Rare (grønn/lime) til det som gikk bra. Tailwind v4 bruker de samme OKLCH-verdiene i klasser som `text-yellow-400`.

**Spill:** Rainbow Six Siege, RuneLite, Dead by Daylight og GTA 6, fra `includes/data/spill-data.php`. Samme liste brukes ved registrering og i Ny ticket. GTA 6 vises, men kan ikke velges før det er utgitt. Brukeren må ha minst ett spill.

**3D-modeller (CC BY, Sketchfab):** `frontend/models/rainbow_six_siege_drone/`, `runescape_wizardhat/`, `lucia/` og `dead_by_daylight_-_demogorgon/`. Skaper og lisens står i `license.txt` i hver mappe. Finnes ikke en modell, vises coverbildet i stedet.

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
            htaccess["🔒 .htaccess<br/>includes/ og visning/ gir 403"]
            oppsett["oppsett.php, lastes av alle sider<br/>session_start (HttpOnly)"]
        end

        subgraph sikkerhet["🔐 Sikkerhet: includes/"]
            csrf["CSRF<br/>csrfFelt(), gyldigCsrf()<br/>hash_equals (timing), engangs (replay)"]
            authn["Autentisering: auth.php<br/>riktigPassord() Argon2id<br/>loggInn() regenerate_id (fixation)"]
            authz["Autorisering<br/>krev-innlogging.php: innlogget?<br/>innboks.php: admin eller support?"]
            hmac["Reset-lenke: auth.php<br/>tilbakestillingsHmac()<br/>🔐 config.local.php"]
        end

        subgraph konto["👤 Konto"]
            registrer["registrer.php<br/>svaktPassord(), samme svar"]
            login["login.php"]
            loggut["loggut.php<br/>loggUt()"]
        end

        subgraph forside["🏠 Forside, profil og spill"]
            index["index.php<br/>hentTickets(), antallUleste()"]
            profil["profil.php<br/>nytt passord, fjern spill"]
            velgspill["velgspill.php<br/>gyldigeSpillIder()"]
        end

        subgraph ticketBlokk["🎫 Ticket, kontakt og vilkår"]
            tickets["tickets.php<br/>spillKanVelges(), PRG"]
            kontakt["kontaktoss.php<br/>godkjentskjema.php (PRG)"]
            innboks["innboks.php"]
            vilkar["vilkar.php"]
        end

        subgraph glemt["🔁 Glemt passord"]
            reset["tilbakestillpassord.php"]
            nytt["nyttpassord.php<br/>no-referrer, hash_equals"]
        end

        subgraph visning["🎨 visning/: maler"]
            maler["header, sider, footer<br/>require til slutt fra alle sider<br/>escape() (XSS)"]
        end
    end

    subgraph database["💾 DATABASE: midlertidig lagring"]
        dataFiler["includes/data/<br/>bruker (Argon2id), spill,<br/>tickets, innboks, vilkar-tekster"]
        sesjon[("$_SESSION<br/>loggetinn, csrf, spill,<br/>tickets, henvendelser, passord")]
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
    authn --> dataFiler
    sikkerhet --> sesjon
    ticketBlokk --> sesjon
    hmac --> errorLog
    dataFiler -.->|"erstattes"| fremtid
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
    class dataFiler,sesjon lager
    class maler visningStil
    class fremtid fremtidStil
```

### 2. Oversikt

Hver side starter med `oppsett.php` og slutter med `visning/`. Brukeren kan aldri åpne `includes/` eller `visning/` direkte, de er låst med `.htaccess`.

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
        apneSider["Åpne sider<br/>login, registrer, loggut, kontaktoss,<br/>godkjentskjema, tilbakestillpassord,<br/>nyttpassord, vilkar"]
        laasteSider["Låste sider<br/>index, tickets, innboks,<br/>profil, velgspill"]
    end

    subgraph includesBlokk["⚙️ includes/ 🔒 .htaccess"]
        oppsett["oppsett.php<br/>session_start (HttpOnly), CSRF"]
        config["🔐 config.local.php<br/>HEMMELIG_NOKKEL, BASE_URL"]
        funksjoner["funksjoner.php<br/>escape, validering, spill, tickets"]
        auth["auth.php<br/>innlogging, Argon2id, HMAC"]
        krev["krev-innlogging.php"]
    end

    subgraph lagring["💾 Lagring"]
        dataFiler["includes/data/<br/>bruker, spill, tickets,<br/>innboks, vilkar-tekster"]
        sesjon[("$_SESSION")]
    end

    subgraph visningBlokk["🎨 visning/ 🔒 .htaccess"]
        header["header.php<br/>ariaCurrent(), logo, hero"]
        sider["sider/*.php<br/>feilmeldinger, skjema-logo"]
        footer["footer.php<br/>toast.php, ny-ticket-modal.php"]
    end

    gamer -->|"forespørsel"| roten
    roten -->|"require_once"| oppsett
    oppsett --> config
    oppsett --> funksjoner
    oppsett --> auth
    oppsett --> lagring
    laasteSider -->|"require"| krev
    roten -->|"require til slutt"| header
    header --> sider --> footer
    footer -->|"escape() (XSS)"| gamer

    classDef ute fill:#FFD700,stroke:#333,stroke-width:2px,color:black
    classDef rot fill:#87CEEB,stroke:#333,stroke-width:2px,color:darkblue
    classDef includes fill:#90EE90,stroke:#333,stroke-width:2px,color:darkgreen
    classDef hemmeligStil fill:#FF6347,stroke:#8B0000,stroke-width:2px,color:white
    classDef lager fill:#E6E6FA,stroke:#333,stroke-width:2px,color:darkblue
    classDef visningStil fill:#FFE4B5,stroke:#333,stroke-width:2px,color:black

    class gamer ute
    class apneSider,laasteSider rot
    class oppsett,funksjoner,auth,krev includes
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
    subgraph registrering["📝 Registrering: registrer.php"]
        direction LR
        registrer["registrer.php<br/>tekst(), gyldigEpost()"] -->|"1"| svakt["funksjoner.php: svaktPassord()<br/>PASSORD_MIN 15 (NIST)"]
        svakt -->|"2"| iBruk["auth.php: epostErIBruk()<br/>strtolower()"]
        iBruk -->|"3. Samme svar (enumeration)"| errorLog["📝 error.log<br/>dummy e-post"]
    end

    subgraph innlogging["🔑 Innlogging: login.php"]
        direction LR
        krev["krev-innlogging.php<br/>ikke innlogget"] -->|"1"| login["login.php"]
        login -->|"2. POST"| csrf["oppsett.php: gyldigCsrf()<br/>hash_equals (timing)<br/>nytt token (replay)"]
        csrf -->|"3"| riktig["auth.php: riktigPassord()<br/>Argon2id, alltid (timing)"]
        riktig -->|"4"| hent["hentNyttEllerTestPassordHash()<br/>$_SESSION, ellers bruker-data.php"]
        hent -->|"5. Riktig"| loggInn["auth.php: loggInn()<br/>regenerate_id (fixation)"]
        loggInn -->|"6"| index["index.php"]
    end

    subgraph utlogging["🚪 Utlogging: loggut.php"]
        direction LR
        loggutModal["visning/loggut-modal.php<br/>Er du sikker?, csrfFelt()"] -->|"1. POST"| loggut["loggut.php<br/>GET går til index.php"]
        loggut -->|"2"| csrfUt["oppsett.php: gyldigCsrf()<br/>logout CSRF"]
        csrfUt -->|"3"| loggUtFn["auth.php: loggUt()<br/>tømmer, beholder nytt passord"]
        loggUtFn -->|"4"| loginUt["login.php?loggetut=1<br/>toast()"]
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
        index["index.php"] -->|"1"| hentT["hentTickets()<br/>siste 2 med array_slice()"]
        hentT -->|"2"| uleste["antallUleste()<br/>X trenger oppmerksomhet"]
        uleste -->|"3"| brukerSpill["hentBrukerensSpill()<br/>implode() spillnavn"]
        brukerSpill -->|"4"| forsideVisning["visning/sider/index.php<br/>statusFarge(), alvorlighetsFarge(), escape()"]
    end

    subgraph velg["🎮 Velg spill: velgspill.php (låst)"]
        direction LR
        velgspill["velgspill.php<br/>brukerensSpillIder()"] -->|"1. POST spill[]"| gyldige["gyldigeSpillIder()<br/>spillKanVelges(), is_string"]
        gyldige -->|"2"| ikkeUtgitt["ikkeUtgitteSpill()<br/>GTA 6 gir feil"]
        ikkeUtgitt -->|"3. Minst ett"| sesjonSpill[("$_SESSION['spill']")]
        sesjonSpill -->|"4. Redirect"| profilLagret["profil.php?spill=lagret<br/>toast()"]
    end

    subgraph profil["👤 Profil: profil.php (låst)"]
        direction LR
        profilSide["profil.php<br/>faner med ariaCurrent()"] -->|"passord"| profilPassord["riktigPassord(), svaktPassord()<br/>Argon2id"]
        profilPassord --> sesjonPassord[("$_SESSION['passord']")]
        profilSide -->|"fjern spill"| fjern["brukerensSpillIder()<br/>minst ett igjen"]
        profilSide -->|"profil, varsler"| ikkeLagret["gyldigEpost(), BIO_MAKS<br/>lagres ikke ennå"]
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

Brukeren sender en ticket, og den dukker opp i listen. Hvem som helst kan bruke kontaktskjemaet, men bare admin og support ser innboksen.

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
        modal["visning/ny-ticket-modal.php<br/>csrfFelt() (replay)"] -->|"1. POST"| tickets["tickets.php<br/>tekst(), spillKanVelges()<br/>TITTEL_MAKS, MELDING_MAKS"]
        tickets -->|"2. Lagres"| sesjonT[("$_SESSION['tickets']")]
        sesjonT -->|"3. Redirect ?ny=lagret (PRG)"| hentT["hentTickets()<br/>+ tickets-data.php, nyeste først"]
        hentT -->|"4"| liste["visning/sider/tickets.php<br/>statusFarge(), escape(), toast()"]
    end

    subgraph kontakt["✉️ Kontakt: kontaktoss.php (åpen)"]
        direction LR
        kontaktSide["kontaktoss.php<br/>gyldigEpost(), EMNE_MAKS<br/>egen e-post hvis innlogget"] -->|"1. Lagres"| sesjonH[("$_SESSION['henvendelser']")]
        sesjonH -->|"2. Redirect (PRG)"| godkjent["godkjentskjema.php<br/>toast: Melding sendt"]
        godkjent -.->|"3. Leses av"| innboks["innboks.php<br/>bare admin og support<br/>+ innboks-data.php"]
    end

    subgraph vilkar["📜 Vilkår: vilkar.php (åpen)"]
        direction LR
        vilkarSide["vilkar.php<br/>tekst(), språk: no eller en"] --> vilkarData["includes/data/vilkar-tekster.php"]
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
        reset["tilbakestillpassord.php<br/>gyldigEpost()<br/>samme toast uansett"]
        nyttPassord["nyttpassord.php<br/>no-referrer<br/>e-post, utløpstid, hash_equals"]
        login["login.php?passord=endret<br/>toast()"]
    end

    subgraph includesBlokk["⚙️ includes/"]
        hent["auth.php:<br/>hentNyttEllerTestPassordHash()"]
        hmac["auth.php: tilbakestillingsHmac()<br/>json_encode, sha256"]
        config["🔐 config.local.php<br/>HEMMELIG_NOKKEL, BASE_URL"]
        svakt["funksjoner.php: svaktPassord()<br/>PASSORD_MIN 15"]
    end

    errorLog["📝 error.log<br/>signert lenke"]
    sesjon[("$_SESSION['passord']<br/>Argon2id")]

    reset -->|"1. Riktig e-post"| hmac
    hent -.-> hmac
    config -.-> hmac
    hmac -->|"2. Lenke med BASE_URL"| errorLog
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

> **Sjekk:** `.htaccess` virker bare hvis Apache tillater det (`AllowOverride`). Åpne `includes/funksjoner.php` og `visning/header.php` under siden i XAMPP og bekreft at du får 403 på begge.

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
- [ ] Logge ut andre sesjoner når passordet endres eller tilbakestilles (`profil.php`, `nyttpassord.php`). Nå overlever de passordbyttet
- [ ] Gode programmeringsvaner fra kapittel 7 (kommentarer, PHPDoc, omdøping, tester, feilhåndtering osv.)
- [ ] Legge til klasser
- [ ] Sjekke for redundans osv.
