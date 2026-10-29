# Arkitektur

Hvordan data flyter gjennom SpillKrasj, i tre diagrammer. Kildene ligger i diagrams/.

- [1. En forespørsel](#1-en-forespørsel)
- [2. De tre klassene](#2-de-tre-klassene)
- [3. Sesjon og innlogging](#3-sesjon-og-innlogging)

## 1. En forespørsel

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

    subgraph oppsett["1. OPPSETT: includes/setup.inc.php"]
        direction LR
        feilhandtering["error-handling.inc.php<br/>advarsler blir unntak"] --> sesjonStart["session_start()<br/>HttpOnly-cookie"] --> filer["config.local, functions,<br/>de tre klassene"] --> objekter["$bruker, $sakKilde, $spillKatalog<br/>fra data/ og $_SESSION"]
    end

    subgraph csrfBlokk["2. CSRF: setup.inc.php"]
        direction LR
        csrfSjekk{"POST: gyldig<br/>engangskode?"} -->|"Nei"| stopp["403 og exit"]
        csrfSjekk -->|"Ja, eller GET"| nyKode["Ny engangskode<br/>$_SESSION['csrf']"] --> menyData["$loggetInn, $antallSaker"]
    end

    subgraph vaktBlokk["3. VAKT: login-guard.inc.php"]
        direction LR
        vakt{"innlogget?"} -->|"Nei"| tilLogin["login.php"]
    end

    subgraph logikk["4. LOGIKK: siden i roten, f.eks. tickets.php"]
        direction LR
        skjema["SKJEMABEHANDLING<br/>hentTekst(), validering, $feil"] -->|"Ingen feil"| lagring["Lagre i $_SESSION<br/>header('Location: ...'), exit"] --> prg["Ny GET (PRG)"]
        skjema -->|"Feil, eller GET"| sidedata["SIDEDATA<br/>variabler til visningen"]
    end

    subgraph visning["5. VISNING: views/"]
        direction LR
        header["header.inc.php"] --> sideMal["pages/tickets.inc.php<br/>sikreTekst() mot XSS"] --> footer["footer.inc.php"] --> ferdig["Ferdig HTML<br/>til nettleseren"]
    end

    nettleser -->|"forespørsel"| oppsett
    oppsett --> csrfBlokk
    csrfBlokk -->|"Ja, eller GET"| vaktBlokk
    vaktBlokk -->|"Ja, eller åpen side"| logikk
    logikk -->|"Feil, eller GET"| visning

    classDef ute fill:#FFD700,stroke:#333,stroke-width:2px,color:black
    classDef includes fill:#90EE90,stroke:#333,stroke-width:2px,color:darkgreen
    classDef rot fill:#87CEEB,stroke:#333,stroke-width:2px,color:darkblue
    classDef visningStil fill:#FFE4B5,stroke:#333,stroke-width:2px,color:black
    classDef laas fill:#FF6347,stroke:#8B0000,stroke-width:2px,color:white

    class nettleser ute
    class feilhandtering,sesjonStart,filer,objekter,csrfSjekk,nyKode,menyData includes
    class vakt,skjema,lagring,sidedata,tilLogin,prg rot
    class header,sideMal,footer,ferdig visningStil
    class stopp laas
```

## 2. De tre klassene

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

## 3. Sesjon og innlogging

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
