# Architecture

How data flows through SpillKrasj, in three diagrams. The sources are in diagrams/.

- [1. A request](#1-a-request)
- [2. Pages, functions and database](#2-pages-functions-and-database)
- [3. Session and login](#3-session-and-login)

## 1. A request

Every page runs in the same order: setup, guard, CSRF, logic and view. The session is started and the database connected in the setup, before the page does anything.

```mermaid
---
config:
  flowchart:
    nodeSpacing: 25
    rankSpacing: 40
---
flowchart TB
    nettleser(["Browser"])

    subgraph oppsett["1. SETUP: includes/db.inc.php"]
        direction LR
        feilhandtering["error-handling.inc.php<br/>warnings become exceptions"] --> sesjonStart["session_start()<br/>HttpOnly, SameSite=Strict"] --> filer["security, validation, functions,<br/>users, tickets, inbox, mail,<br/>config.local, logger, uploads"] --> tilkobling{"new PDO(...)<br/>connected?"}
        tilkobling -->|"No"| startskjerm["Start screen<br/>500 and Prøv igjen"]
    end

    subgraph vaktBlokk["2. GUARD: requireLogin($pdo)"]
        direction LR
        vakt{"isLoggedIn() and<br/>not blocked in the database?"} -->|"No"| tilLogin["login.php"]
    end

    subgraph csrfBlokk["3. CSRF: checkCsrf()"]
        direction LR
        csrfSjekk{"POST: valid<br/>one-time token?"} -->|"No"| stopp["403 and exit"]
        csrfSjekk -->|"Yes"| kastKode["Token is discarded<br/>against replay"]
    end

    subgraph logikk["4. LOGIC: the page in the root, e.g. tickets.php"]
        direction LR
        skjema["FORM HANDLING<br/>inputText(), ...Errors(), $errors"] -->|"No errors"| lagring["Save with PDO<br/>prepare() and execute()"] --> videresending["redirect()<br/>303 See Other"] --> prg["New GET (PRG)"]
        skjema -->|"Errors, or GET"| sidedata["PAGE DATA<br/>queries for the view"]
    end

    subgraph visning["5. VIEW: views/"]
        direction LR
        header["header.inc.php"] --> sideMal["pages/tickets.inc.php<br/>escapeHtml() against XSS"] --> footer["footer.inc.php"] --> ferdig["Finished HTML<br/>to the browser"]
    end

    nettleser -->|"request"| oppsett
    oppsett -->|"Connected"| vaktBlokk
    vaktBlokk -->|"Yes, or open page"| csrfBlokk
    csrfBlokk -->|"Yes, or GET"| logikk
    logikk -->|"Errors, or GET"| visning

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

## 2. Pages, functions and database

The pages in the root call functions in includes/, and only the functions talk to the database. All of them get `$pdo` from `db.inc.php`. Backups, uploaded files and the event log are stored in `C:\ProgramData\SpillKrasj`, outside the web root. Email goes out through `mail()`, and the player count comes from the Steam Web API.

```mermaid
---
config:
  flowchart:
    nodeSpacing: 25
    rankSpacing: 50
---
flowchart LR
    subgraph sider["Pages in the root"]
        oppsettSide["index.php<br/>initialise or restore"]
        kontoSider["login.php, registration.php,<br/>password-reset.php,<br/>profile.php, user.php"]
        sakSider["home.php, tickets.php,<br/>ticket.php"]
        filSider["attachment.php, avatar.php,<br/>export.php"]
        innboksSider["inbox.php,<br/>contact.php"]
        adminSide["admin.php<br/>admin only"]
    end

    subgraph funksjoner["includes/: functions"]
        oppsettFil["setup.inc.php<br/>CREATE TABLE and demo data"]
        brukerFil["users.inc.php<br/>findUser(), createUser(),<br/>changePassword(), resetLink(),<br/>newsletterRecipients()"]
        sakFil["tickets.inc.php<br/>findTickets(), createTicket(),<br/>setStatus(), closeKnownCrash(),<br/>addPost(), ticketPosts()"]
        krasjqlFil["krasjql.inc.php<br/>krasjqlParts(),<br/>runKrasjql()"]
        handlere["new-ticket.inc.php,<br/>ticket-actions.inc.php<br/>form handling"]
        opplastingFil["uploads.inc.php<br/>uploadErrors(), saveCrashDump(),<br/>saveResizedImage()"]
        innboksFil["inbox.inc.php<br/>notifyTicket(), inboxMessages(),<br/>deleteInboxMessage()"]
        epostFil["mail.inc.php, newsletter.inc.php<br/>sendEmail(), sendTicketEmail(),<br/>sendNewsletter()"]
        loggFil["logger.inc.php<br/>logEvent(), latestEvents()"]
        steamFil["steam.inc.php, api.inc.php<br/>currentPlayers()"]
        backupFil["backup.inc.php<br/>createBackup(), restoreBackup(),<br/>tableChecksums()"]
    end

    tilkobling["db.inc.php<br/>$pdo"]
    config["config.local.inc.php<br/>SECRET_KEY, SITE_URL, DB_PASS,<br/>DATA_DIR, MAIL_REDIRECT_TO"]
    backupConfig["config.local.cnf<br/>backup_user"]
    dataLager[("C:\ProgramData\SpillKrasj<br/>spillkrasj.sql, spillkrasj.checksum,<br/>events.log, vedlegg")]
    smtp(["mail() and sendmail<br/>SMTP"])
    steamApi(["Steam Web API<br/>player count"])

    subgraph database["Database spillkrasj: 12 tables, InnoDB"]
        brukerTabeller[("swx_brukere<br/>swx_roller")]
        spillTabeller[("swx_spill<br/>swx_bruker_spill")]
        krasjTabeller[("swx_krasj<br/>swx_feilkoder<br/>swx_moduler")]
        kjenteKrasj[("swx_kjente_krasj")]
        sakTabeller[("swx_saker<br/>swx_sak_ansvarlige<br/>swx_innlegg")]
        innboksTabell[("swx_innboks")]
    end

    oppsettSide --> oppsettFil
    oppsettSide -->|"restore"| backupFil
    kontoSider --> brukerFil
    kontoSider -->|"registration, reset, lock"| epostFil
    kontoSider -->|"profile picture"| opplastingFil
    sakSider --> sakFil
    sakSider --> krasjqlFil
    sakSider --> handlere
    sakSider -->|"home.php"| steamFil
    filSider -->|"owner or staff"| sakFil
    innboksSider --> innboksFil
    adminSide --> backupFil
    adminSide -->|"newsletter"| epostFil
    adminSide --> loggFil
    krasjqlFil --> sakFil
    handlere --> sakFil
    handlere -->|".dmp or screenshot"| opplastingFil
    sakFil -->|"setStatus(), replies"| innboksFil
    innboksFil -->|"varsel_svar = 1"| epostFil

    oppsettFil -->|"creates all"| database
    brukerFil --> brukerTabeller
    sakFil --> spillTabeller
    sakFil --> krasjTabeller
    sakFil -->|"the bot"| kjenteKrasj
    sakFil --> sakTabeller
    innboksFil --> innboksTabell
    backupFil -->|"CHECKSUM TABLE,<br/>mysqldump and mysql"| database
    backupFil --> dataLager
    opplastingFil --> dataLager
    loggFil --> dataLager
    filSider -->|"read the file"| dataLager
    epostFil --> smtp
    steamFil --> steamApi

    config -.->|"DB_HOST, DB_USER, DB_PASS"| tilkobling
    config -.->|"resetLink()"| brukerFil
    config -.->|"MAIL_REDIRECT_TO"| epostFil
    backupConfig -.->|"--defaults-file"| backupFil
    tilkobling -.->|"$pdo to all the functions"| funksjoner

    classDef lager fill:#E6E6FA,stroke:#333,stroke-width:2px,color:darkblue
    classDef includes fill:#90EE90,stroke:#333,stroke-width:2px,color:darkgreen
    classDef rot fill:#87CEEB,stroke:#333,stroke-width:2px,color:darkblue
    classDef hemmeligStil fill:#FF6347,stroke:#8B0000,stroke-width:2px,color:white
    classDef ute fill:#FFD700,stroke:#333,stroke-width:2px,color:black

    class brukerTabeller,spillTabeller,krasjTabeller,kjenteKrasj,sakTabeller,innboksTabell,dataLager lager
    class oppsettFil,brukerFil,sakFil,krasjqlFil,handlere,opplastingFil,innboksFil,epostFil,loggFil,steamFil,backupFil,tilkobling includes
    class oppsettSide,kontoSider,sakSider,filSider,innboksSider,adminSide rot
    class config,backupConfig hemmeligStil
    class smtp,steamApi ute
```

## 3. Session and login

Logged in means that `$_SESSION` has `bruker_id`, `brukernavn` and `rolle`. New session ID on login and logout, the CSRF one-time token is discarded after every POST, and the reset link is signed with HMAC and sent by email.

```mermaid
---
config:
  flowchart:
    nodeSpacing: 25
    rankSpacing: 40
---
flowchart TB
    subgraph sesjonBlokk["Session and CSRF: db.inc.php and security.inc.php"]
        direction LR
        start["session_start()<br/>HttpOnly and SameSite=Strict"] --> felt["csrfField()<br/>random_bytes(32) in the form"] --> sjekk{"checkCsrf(): hash_equals()<br/>against $_SESSION['csrf']?"}
        sjekk -->|"No"| nekt["403"]
        sjekk -->|"Yes"| kastKode["Token is discarded<br/>against replay"]
    end

    subgraph registreringBlokk["Registration: registration.php"]
        direction LR
        regSkjema["POST username, email, password"] --> regSjekk["usernameErrors(), emailErrors(),<br/>passwordErrors()"] --> opprett["createUser()<br/>swx_brukere and swx_roller<br/>in one transaction"] --> sammeSvar["Same answer whether<br/>the email exists or not"]
        regSjekk -->|"Email exists"| kontoEpost["sendEmail()<br/>Du har allerede en konto"] --> sammeSvar
    end

    subgraph innloggingBlokk["Login: login.php"]
        direction LR
        loginSkjema["POST email and password"] --> sjekkPassord["findUser() and password_verify()<br/>always run (timing)"]
        sjekkPassord -->|"Wrong, blocked or locked<br/>(5 wrong gives 15 min)"| feilmelding["Feil e-post eller passord"]
        feilmelding -->|"5th wrong"| laasEpost["sendEmail()<br/>Kontoen din er låst"]
        sjekkPassord -->|"Right"| regenerer["session_regenerate_id(true)<br/>against session fixation"]
        regenerer --> settSesjon["$_SESSION: bruker_id,<br/>brukernavn, rolle"] --> forside["home.php"]
    end

    subgraph vaktBlokk["Locked pages: requireLogin($pdo)"]
        direction LR
        vakt{"isLoggedIn()?"} -->|"No"| tilLogin["login.php"]
        vakt -->|"Yes"| aktivSjekk{"sperret = 0<br/>in swx_brukere?"}
        aktivSjekk -->|"No, blocked"| kastUt["login.php?message=banned"]
        aktivSjekk -->|"Yes"| rolleSjekk["The page is shown<br/>hasRole() and isStaff()<br/>control the actions"]
    end

    subgraph utloggingBlokk["Logout: logout.php, POST only"]
        direction LR
        tomming["$_SESSION is emptied"] --> regenererUt["session_regenerate_id(true)"] --> loggetUt["login.php?message=loggedout"]
    end

    subgraph glemtBlokk["Forgotten password"]
        direction LR
        reset["password-reset.php<br/>same answer either way"] -->|"resetLink()"| resetEpost["sendEmail()<br/>HMAC link, 60 sec"]
        resetEpost --> nyttPassord["new-password.php<br/>isValidResetLink()"]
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
    class resetEpost,kontoEpost,laasEpost ute
    class nekt,kastUt laas
```
