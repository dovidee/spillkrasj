# Arkitektur

Hvordan data flyter gjennom SpillKrasj, i tre diagrammer. Kildene ligger i diagrams/.

- [1. En forespørsel](#1-en-forespørsel)
- [2. Sider, funksjoner og database](#2-sider-funksjoner-og-database)
- [3. Sesjon og innlogging](#3-sesjon-og-innlogging)

## 1. En forespørsel

Hver side går i samme rekkefølge: oppsett, vakt, CSRF, logikk og visning. Sesjonen startes og databasen kobles til i oppsettet, før siden gjør noe.

```mermaid
---
config:
  flowchart:
    nodeSpacing: 25
    rankSpacing: 40
---
flowchart TB
    nettleser(["Nettleser"])

    subgraph oppsett["1. OPPSETT: includes/db.inc.php"]
        direction LR
        feilhandtering["error-handling.inc.php<br/>advarsler blir unntak"] --> sesjonStart["session_start()<br/>HttpOnly, SameSite=Strict"] --> filer["security, validation, functions,<br/>users, tickets, inbox,<br/>config.local.inc.php"] --> tilkobling{"new PDO(...)<br/>koblet til?"}
        tilkobling -->|"Nei"| startskjerm["Startskjermen<br/>500 og Prøv igjen"]
    end

    subgraph vaktBlokk["2. VAKT: requireLogin($pdo)"]
        direction LR
        vakt{"isLoggedIn() og<br/>ikke sperret i databasen?"} -->|"Nei"| tilLogin["login.php"]
    end

    subgraph csrfBlokk["3. CSRF: checkCsrf()"]
        direction LR
        csrfSjekk{"POST: gyldig<br/>engangskode?"} -->|"Nei"| stopp["403 og exit"]
        csrfSjekk -->|"Ja"| kastKode["Koden kastes<br/>mot replay"]
    end

    subgraph logikk["4. LOGIKK: siden i roten, f.eks. tickets.php"]
        direction LR
        skjema["SKJEMABEHANDLING<br/>inputText(), ...Errors(), $errors"] -->|"Ingen feil"| lagring["Lagre med PDO<br/>prepare() og execute()"] --> videresending["redirect()<br/>303 See Other"] --> prg["Ny GET (PRG)"]
        skjema -->|"Feil, eller GET"| sidedata["SIDEDATA<br/>spørringer til visningen"]
    end

    subgraph visning["5. VISNING: views/"]
        direction LR
        header["header.inc.php"] --> sideMal["pages/tickets.inc.php<br/>escapeHtml() mot XSS"] --> footer["footer.inc.php"] --> ferdig["Ferdig HTML<br/>til nettleseren"]
    end

    nettleser -->|"forespørsel"| oppsett
    oppsett -->|"Koblet til"| vaktBlokk
    vaktBlokk -->|"Ja, eller åpen side"| csrfBlokk
    csrfBlokk -->|"Ja, eller GET"| logikk
    logikk -->|"Feil, eller GET"| visning

    classDef ute fill:#FFD700,stroke:#333,stroke-width:2px,color:black
    classDef includes fill:#90EE90,stroke:#333,stroke-width:2px,color:darkgreen
    classDef rot fill:#87CEEB,stroke:#333,stroke-width:2px,color:darkblue
    classDef visningStil fill:#FFE4B5,stroke:#333,stroke-width:2px,color:black
    classDef laas fill:#FF6347,stroke:#8B0000,stroke-width:2px,color:white

    class nettleser ute
    class feilhandtering,sesjonStart,filer,tilkobling,vakt,csrfSjekk,kastKode includes
    class skjema,lagring,videresending,sidedata,tilLogin,prg rot
    class header,sideMal,footer,ferdig visningStil
    class stopp,startskjerm laas
```

## 2. Sider, funksjoner og database

Sidene i roten kaller funksjoner i includes/, og bare funksjonene snakker med databasen. Alle får `$pdo` fra `db.inc.php`.

```mermaid
---
config:
  flowchart:
    nodeSpacing: 25
    rankSpacing: 50
---
flowchart LR
    subgraph sider["Sidene i roten"]
        oppsettSide["index.php<br/>initialiser eller gjenopprett"]
        kontoSider["login.php, registration.php,<br/>profile.php, user.php"]
        sakSider["home.php, tickets.php,<br/>ticket.php"]
        innboksSider["inbox.php,<br/>contact.php"]
    end

    subgraph funksjoner["includes/: funksjoner"]
        oppsettFil["setup.inc.php<br/>CREATE TABLE og demodata"]
        brukerFil["users.inc.php<br/>findUser(), createUser(),<br/>changePassword(), resetLink()"]
        sakFil["tickets.inc.php<br/>findTickets(), createTicket(),<br/>setStatus(), updateCrash(),<br/>closeKnownCrash(), addPost()"]
        krasjqlFil["krasjql.inc.php<br/>krasjqlParts(),<br/>runKrasjql()"]
        handlere["new-ticket.inc.php,<br/>ticket-actions.inc.php<br/>skjemabehandling"]
        innboksFil["inbox.inc.php<br/>notifyTicket(), inboxMessages(),<br/>deleteInboxMessage()"]
        backupFil["backup.inc.php<br/>createBackup(), restoreBackup(),<br/>tableChecksums()"]
    end

    tilkobling["db.inc.php<br/>$pdo"]
    config["config.local.inc.php<br/>SECRET_KEY, SITE_URL, DB_PASS"]
    backupConfig["config.local.cnf<br/>backup_user"]
    backupLager[("C:\ProgramData\SpillKrasj<br/>spillkrasj.sql<br/>spillkrasj.checksum")]

    subgraph database["Databasen spillkrasj: 12 tabeller, InnoDB"]
        brukerTabeller[("swx_brukere<br/>swx_roller")]
        spillTabeller[("swx_spill<br/>swx_bruker_spill")]
        krasjTabeller[("swx_krasj<br/>swx_feilkoder<br/>swx_moduler")]
        kjenteKrasj[("swx_kjente_krasj")]
        sakTabeller[("swx_saker<br/>swx_sak_ansvarlige<br/>swx_innlegg")]
        innboksTabell[("swx_innboks")]
    end

    oppsettSide --> oppsettFil
    oppsettSide -->|"gjenopprett"| backupFil
    kontoSider -->|"profile.php, bare admin"| backupFil
    kontoSider --> brukerFil
    sakSider --> sakFil
    sakSider --> krasjqlFil
    sakSider --> handlere
    innboksSider --> innboksFil
    krasjqlFil --> sakFil
    handlere --> sakFil
    sakFil -->|"setStatus()"| innboksFil

    oppsettFil -->|"lager alle"| database
    brukerFil --> brukerTabeller
    sakFil --> spillTabeller
    sakFil --> krasjTabeller
    sakFil -->|"boten"| kjenteKrasj
    sakFil --> sakTabeller
    innboksFil --> innboksTabell
    backupFil -->|"CHECKSUM TABLE,<br/>mysqldump og mysql"| database
    backupFil --> backupLager

    config -.->|"DB_HOST, DB_USER, DB_PASS"| tilkobling
    config -.->|"resetLink()"| brukerFil
    backupConfig -.->|"--defaults-file"| backupFil
    tilkobling -.->|"$pdo til alle funksjonene"| funksjoner

    classDef lager fill:#E6E6FA,stroke:#333,stroke-width:2px,color:darkblue
    classDef includes fill:#90EE90,stroke:#333,stroke-width:2px,color:darkgreen
    classDef rot fill:#87CEEB,stroke:#333,stroke-width:2px,color:darkblue
    classDef hemmeligStil fill:#FF6347,stroke:#8B0000,stroke-width:2px,color:white

    class brukerTabeller,spillTabeller,krasjTabeller,kjenteKrasj,sakTabeller,innboksTabell,backupLager lager
    class oppsettFil,brukerFil,sakFil,krasjqlFil,handlere,innboksFil,backupFil,tilkobling includes
    class oppsettSide,kontoSider,sakSider,innboksSider rot
    class config,backupConfig hemmeligStil
```

## 3. Sesjon og innlogging

Innlogget betyr at `$_SESSION` har `bruker_id`, `brukernavn` og `rolle`. Ny sesjons-ID ved inn- og utlogging, CSRF-engangskoden kastes etter hver POST, og tilbakestillingslenken er signert med HMAC.

```mermaid
---
config:
  flowchart:
    nodeSpacing: 25
    rankSpacing: 40
---
flowchart TB
    subgraph sesjonBlokk["Sesjon og CSRF: db.inc.php og security.inc.php"]
        direction LR
        start["session_start()<br/>HttpOnly og SameSite=Strict"] --> felt["csrfField()<br/>random_bytes(32) i skjemaet"] --> sjekk{"checkCsrf(): hash_equals()<br/>mot $_SESSION['csrf']?"}
        sjekk -->|"Nei"| nekt["403"]
        sjekk -->|"Ja"| kastKode["Koden kastes<br/>mot replay"]
    end

    subgraph registreringBlokk["Registrering: registration.php"]
        direction LR
        regSkjema["POST brukernavn, e-post, passord"] --> regSjekk["usernameErrors(), emailErrors(),<br/>passwordErrors()"] --> opprett["createUser()<br/>swx_brukere og swx_roller<br/>i en transaksjon"] --> sammeSvar["Samme svar uansett<br/>om e-posten finnes"]
    end

    subgraph innloggingBlokk["Innlogging: login.php"]
        direction LR
        loginSkjema["POST e-post og passord"] --> sjekkPassord["findUser() og password_verify()<br/>kjøres alltid (timing)"]
        sjekkPassord -->|"Feil, sperret eller låst<br/>(5 feil gir 15 min)"| feilmelding["Feil e-post eller passord"]
        sjekkPassord -->|"Riktig"| regenerer["session_regenerate_id(true)<br/>mot sesjonsfiksering"]
        regenerer --> settSesjon["$_SESSION: bruker_id,<br/>brukernavn, rolle"] --> forside["home.php"]
    end

    subgraph vaktBlokk["Låste sider: requireLogin($pdo)"]
        direction LR
        vakt{"isLoggedIn()?"} -->|"Nei"| tilLogin["login.php"]
        vakt -->|"Ja"| aktivSjekk{"sperret = 0<br/>i swx_brukere?"}
        aktivSjekk -->|"Nei, sperret"| kastUt["login.php?message=banned"]
        aktivSjekk -->|"Ja"| rolleSjekk["Siden vises<br/>hasRole() og isStaff()<br/>styrer handlingene"]
    end

    subgraph utloggingBlokk["Utlogging: logout.php, bare POST"]
        direction LR
        tomming["$_SESSION tømmes"] --> regenererUt["session_regenerate_id(true)"] --> loggetUt["login.php?message=loggedout"]
    end

    subgraph glemtBlokk["Glemt passord"]
        direction LR
        reset["password-reset.php<br/>samme svar uansett"] -->|"resetLink()"| errorLog["error.log<br/>HMAC-lenke, 60 sek"]
        errorLog --> nyttPassord["new-password.php<br/>isValidResetLink()"]
        nyttPassord -->|"changePassword() Argon2id"| endret["login.php?message=passwordchanged"]
    end

    sesjonBlokk ~~~ registreringBlokk ~~~ innloggingBlokk ~~~ vaktBlokk ~~~ utloggingBlokk ~~~ glemtBlokk

    classDef includes fill:#90EE90,stroke:#333,stroke-width:2px,color:darkgreen
    classDef rot fill:#87CEEB,stroke:#333,stroke-width:2px,color:darkblue
    classDef lager fill:#E6E6FA,stroke:#333,stroke-width:2px,color:darkblue
    classDef ute fill:#FFD700,stroke:#333,stroke-width:2px,color:black
    classDef laas fill:#FF6347,stroke:#8B0000,stroke-width:2px,color:white

    class start,felt,sjekk,kastKode,vakt,aktivSjekk includes
    class regSkjema,regSjekk,sammeSvar,loginSkjema,sjekkPassord,feilmelding,regenerer,forside,tilLogin,rolleSjekk,loggetUt,reset,nyttPassord,endret rot
    class opprett,settSesjon,tomming,regenererUt lager
    class errorLog ute
    class nekt,kastUt laas
```
