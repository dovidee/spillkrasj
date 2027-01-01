# Architecture

How data flows through SpillKrasj, in three diagrams. The reference for each part follows after them. The sources are in diagrams/.

- [1. A request](#1-a-request)
- [2. Pages, functions and database](#2-pages-functions-and-database)
- [3. Session and login](#3-session-and-login)
- [4. Setup and settings](#4-setup-and-settings)
- [5. Project structure](#5-project-structure)
- [6. Database](#6-database)
- [7. Roles](#7-roles)
- [8. KrasjQL](#8-krasjql)
- [9. Crash report and bot](#9-crash-report-and-bot)
- [10. Files](#10-files)
- [11. Email](#11-email)
- [12. Event log](#12-event-log)
- [13. Backup](#13-backup)
- [14. Security](#14-security)
- [15. Hardening for production](#15-hardening-for-production)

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

## 4. Setup and settings

The other choice on the first visit, **Gjenopprett fra sikkerhetskopi**, reads in `C:\ProgramData\SpillKrasj\spillkrasj.sql`. Each step is shown in the status log on the start screen.

The settings are in `includes/config.local.inc.php`, the copy you made in step 2 in the README: your key, the address `http://localhost/spillkrasj/`, the database password from step 3 in the README, `DATA_DIR` (`C:\ProgramData\SpillKrasj`, where backups, uploaded files and the event log are stored) and `MAIL_REDIRECT_TO`. `includes/config.local.cnf` holds the login for `backup_user`, which `mysqldump` and `mysql` read. `config.local.inc.php` is in .gitignore, so your key and inbox stay on your machine. `config.local.cnf` is in git with the demo password from step 3 in the README. Use a new password in production.

The setup locks itself with the file `includes/installed.lock`, so it only runs once.

## 5. Project structure

PHP and frontend are separate. frontend/ has no PHP, only CSS, JavaScript and images.

| Folder | Contains | File type |
|---|---|---|
| / (root) | The pages you open in the browser. attachment.php, avatar.php and export.php send a file instead of a page. index.php is the setup and sends you on to home.php, the main page. Each page reads the form, checks it, saves to the database, and finally includes views/header.inc.php, `views/pages/<same name>.inc.php` and views/footer.inc.php | .php |
| includes/ | Shared PHP, see the list below | .inc.php |
| views/ | PHP files that print the HTML: header, footer, the 3D hero (hero.inc.php), error messages, popups and the start screen (start-screen.inc.php, a full page without header) | .inc.php |
| views/pages/ | The HTML for each page, same name as the page in the root. Pages with several parts (home, profile, tickets, ticket) have a subfolder | .inc.php |
| frontend/ | navbar-logo.html (the logo), mascot.svg (the mascot and favicon), mascot-email.png and spillkrasj-logo-email.png (for email, which does not show SVG), css/, js/, covers/ (game images), models/ (3D models) | CSS, JS, images |

**The files in includes/:**

| File | Does |
|---|---|
| db.inc.php | Loaded first on every page. Starts the session, loads the other files and connects to the database |
| config.local.inc.php | Key, address, database password, `DATA_DIR` and `MAIL_REDIRECT_TO`. Not in git, copied from config.example.inc.php |
| error-handling.inc.php | Turns PHP errors into exceptions and shows a generic error message |
| security.inc.php | `escapeHtml()`, CSRF, `requireLogin()`, `hasRole()`, `redirect()` |
| validation.inc.php | All validation |
| functions.inc.php | Helpers for the views, and `showStartScreen()` |
| users.inc.php, tickets.inc.php, inbox.inc.php | The queries for users, tickets and inbox |
| krasjql.inc.php | KrasjQL |
| new-ticket.inc.php, ticket-actions.inc.php | Form handling loaded by tickets.php and ticket.php |
| setup.inc.php | Creates the tables and the demo data |
| backup.inc.php, config.local.cnf | Backup and restore with `mysqldump` and `mysql`, and the login they use |
| uploads.inc.php | Checks uploaded files and saves them outside the web root |
| mail.inc.php, newsletter.inc.php | Email with `mail()`, and the newsletter |
| logger.inc.php | `logEvent()` and `latestEvents()` for events.log |
| steam.inc.php, api.inc.php | The player count from the Steam Web API |

includes/ and views/ are closed to the browser with .htaccess (`Require all denied`). frontend/ is open, so the browser can fetch CSS, JS and images.

> **Check:** .htaccess only works if Apache allows it (`AllowOverride`). Open includes/functions.inc.php and views/header.inc.php under the site in XAMPP and confirm that you get 403 on both.

## 6. Database

12 InnoDB tables with the prefix `swx_`, created in includes/setup.inc.php. The tables follow third normal form.

| Table | Contains |
|---|---|
| `swx_brukere`, `swx_roller` | The users, and one role per user (bruker, t1, t2, admin, bot) |
| `swx_spill`, `swx_bruker_spill` | The games with aliases (r6, rl, dbd), and which games a user has chosen |
| `swx_feilkoder`, `swx_moduler`, `swx_krasj` | One row from a crash report: `spill,feilkode,modul,sekunder_til_krasj` |
| `swx_kjente_krasj` | The fix for a known crash (game, error code and module) |
| `swx_saker`, `swx_sak_ansvarlige`, `swx_innlegg` | The ticket, the support staff working on it, and the posts in the thread |
| `swx_innboks` | Notifications to a user (`varsel`) and messages from Kontakt oss (`henvendelse`) |

**Upgrade an older database:** tables made before file upload, email and profile pictures were added lack four columns, and the setup does not change existing tables. Run this in phpMyAdmin as root. Existing data is kept:

```sql
ALTER TABLE swx_brukere
    ADD COLUMN IF NOT EXISTS varsel_svar TINYINT(1) NOT NULL DEFAULT 1,
    ADD COLUMN IF NOT EXISTS nyhetsbrev TINYINT(1) NOT NULL DEFAULT 0,
    ADD COLUMN IF NOT EXISTS profilbilde VARCHAR(40) NULL;
ALTER TABLE swx_saker
    ADD COLUMN IF NOT EXISTS vedlegg_fil VARCHAR(40) NULL AFTER vedlegg;
```

## 7. Roles

`hasRole()` and `isStaff()` in security.inc.php check the role where the action happens.

- **Bruker:** sees and replies only to their own tickets, and can reopen a closed ticket.
- **T1 and T2:** see all tickets, change status, priority, error code and assignees, and can lock a ticket.
- **Admin:** the same, and can delete replies and block users.

## 8. KrasjQL

The search field on tickets.php for customer support. With `TKT` the command opens that one ticket, without it the command filters the list.

```
SPILL r6 UNN C5     filters on game and error code
SPILL rl STS åpen   filters on status
SPILL r6 TKT 1      opens ticket 1
```

`STS` takes åpen, behandles, eskalert or lukket. Error codes and modules must already exist in the database.

## 9. Crash report and bot

A new ticket takes either a `.dmp` file or a screenshot (PNG or JPEG), at most 2 MB. The `.dmp` file holds one row `spill,feilkode,modul,sekunder_til_krasj`. If the game, error code and module are in `swx_kjente_krasj`, `spillkrasj` replies with the fix and closes the ticket.

## 10. Files

Only the extensions `.dmp`, `.png`, `.jpg` and `.jpeg` are accepted (an allowlist). Screenshots and profile pictures are drawn again with gd, at most 1280 and 500 pixels on the longest side, so anything hidden in the image is not kept. Every file gets a random name and is saved in `C:\ProgramData\SpillKrasj\vedlegg`, outside the web root. attachment.php and avatar.php send the file only to a logged in user, and an attachment only to the owner of the ticket or to staff, with `Content-Disposition: attachment` and `X-Content-Type-Options: nosniff`.

export.php gives one ticket as CSV with `;` as separator and a UTF-8 BOM, so Excel shows æ, ø and å. Values that start with `=`, `+`, `-` or `@` are made harmless with `csvSafeValue()`, so Excel does not run them as formulas.

## 11. Email

`mail()` hands the email to sendmail in XAMPP, which sends it through an SMTP account.

1. In `C:\xampp\php\php.ini`, under `[mail function]`, set `sendmail_path = "\"C:\xampp\sendmail\sendmail.exe\" -t"`.
2. In `C:\xampp\sendmail\sendmail.ini`, fill in `smtp_server`, `smtp_port`, `smtp_ssl`, `auth_username`, `auth_password` and `force_sender`. Gmail needs an app password.
3. Restart Apache.

The demo users have addresses that do not exist, so `MAIL_REDIRECT_TO` in `includes/config.local.inc.php` sends all email to one test inbox. Leave it empty in production. If sending fails, the reason is in `C:\xampp\sendmail\error.log`.

| Email | Sent when |
|---|---|
| Du har allerede en konto | Someone registers with an email that already has an account |
| Tilbakestill passordet | Someone asks for a new password |
| Kontoen din er låst | Five wrong passwords in a row |
| Nytt svar i sak #N | A new reply in the ticket, if **E-postvarsling ved svar på en sak** is on. Replies to the same ticket land in one thread |
| Nyhetsbrev fra SpillKrasj | Admin sends the newsletter, only to users with **Motta nyhetsbrev på e-post** on |

## 12. Event log

**Find events in the log:** admin actions are written to `C:\ProgramData\SpillKrasj\events.log`, one line per event with the time and a tag. The **Admin** page shows the newest.

| Tag | Event | Example line |
|---|---|---|
| `[SPERRET-BRUKER]` | Admin blocks or unblocks a user | `2026-11-20 21:34:00 \| [SPERRET-BRUKER] admin sperret mika.` |
| `[ROLLE-ENDRING]` | Admin changes a role | `2026-11-20 21:34:00 \| [ROLLE-ENDRING] admin endret rollen til mika fra bruker til t1.` |
| `[SLETTET-INNLEGG]` | Admin deletes a reply | `2026-11-20 21:34:00 \| [SLETTET-INNLEGG] admin slettet innlegg #12 i sak #9.` |
| `[SIKKERHETSKOPI]` | Admin takes a backup, or the database is restored | `2026-11-20 21:34:00 \| [SIKKERHETSKOPI] admin tok sikkerhetskopi av databasen.` |
| `[NYHETSBREV]` | Admin sends the newsletter | `2026-11-20 21:34:00 \| [NYHETSBREV] admin sendte nyhetsbrevet til 2 av 2 abonnenter.` |

Open PowerShell and filter on a tag:

```powershell
Select-String -Path C:\ProgramData\SpillKrasj\events.log -Pattern "SPERRET-BRUKER"
```

## 13. Backup

Admin takes a backup from **Admin**. `createBackup()` runs `mysqldump` and writes two files in `C:\ProgramData\SpillKrasj\`, outside the web root, so the browser can never fetch them:

| File | Content |
|---|---|
| `spillkrasj.sql` | The whole database as SQL |
| `spillkrasj.checksum` | The checksum from `CHECKSUM TABLE` for each table |

Restore: wipe the database as in **Troubleshooting and starting over** in the README, open the site and choose **Gjenopprett fra sikkerhetskopi**. `restoreBackup()` reads the same file in with `mysql` and compares the checksums.

`mysqldump` and `mysql` are taken from PATH. If they are not there, `C:\xampp\mysql\bin\` is used.

Each backup overwrites the previous one. The 3-2-1 rule (three copies, two media, one off site) and scheduled tasks are not included, because they are outside the scope of the project.

## 14. Security

Each point refers to its category in [OWASP Top 10:2025](https://owasp.org/Top10/2025/).

- **CSRF:** one-time token in every form (`csrfField()`). Every page that accepts POST calls `checkCsrf()`, which compares with `hash_equals()` and discards the token afterwards. OWASP A01:2025 Broken Access Control.
- **SQL injection:** prepared statements without emulation (`PDO::ATTR_EMULATE_PREPARES => false`), the `swx_` prefix, and a database user without `DROP`. OWASP A05:2025 Injection.
- **Passwords:** Argon2id (`password_hash()`), and rules following NIST SP 800-63B-4 (`passwordErrors()`). OWASP A04:2025 Cryptographic Failures and A07:2025 Authentication Failures.
- **Login:** `session_regenerate_id(true)` against session fixation, HttpOnly and SameSite=Strict on the session cookie. Registration and forgotten password give the same answer whether or not the email exists. `requireLogin()` reads `sperret` on every page, so a blocked user is thrown out. Five wrong passwords lock the account for 15 minutes, with the same error message as a wrong password. The public forms stop an empty User-Agent and forms submitted in under 2 seconds (`checkBot()`). OWASP A07:2025 Authentication Failures.
- **Password reset:** HMAC-signed link that expires and stops working when the password changes, `SITE_URL` against forged links, and `Referrer-Policy: no-referrer`. OWASP A07:2025 Authentication Failures.
- **Key and address:** `SECRET_KEY` and `SITE_URL` are in includes/config.local.inc.php. The address is fixed, so a forged Host header cannot change the links. A new key is made with `bin2hex(random_bytes(32))`. OWASP A02:2025 Security Misconfiguration.
- **XSS:** text from users and data is printed with `escapeHtml()`. OWASP A05:2025 Injection.
- **Redirects:** `redirect()` sends 303 See Other after POST (Post/Redirect/Get). No OWASP category of its own.
- **Errors:** warnings become exceptions, database errors are logged with `error_log()`, and the user only sees a generic error message. OWASP A10:2025 Mishandling of Exceptional Conditions.
- **Logging of admin actions:** blocking, role changes, deleted replies, backups and newsletters are written to `events.log` with a tag, including who did it. Only admin sees the log. OWASP A09:2025 Security Logging and Alerting Failures.
- **Backup:** only admin can take a backup. `CHECKSUM TABLE` runs before and after `mysqldump`, and after a restore the tables must have the same checksums, otherwise `IntegrityException` is thrown. OWASP A08:2025 Software or Data Integrity Failures.

## 15. Hardening for production

**Production:** not needed for local development. Hide the server version in xampp/apache/conf/extra/httpd-default.conf:

```
ServerTokens Prod
ServerSignature Off
```

With `ServerTokens Full` (the default) it says `Apache/2.4.58 (Win64) OpenSSL/3.1.3`. After the change the Server header only says Apache, without a version. The file is only used if `Include conf/extra/httpd-default.conf` in httpd.conf has no `#` in front.

Hide the PHP version in xampp/php/php.ini:

```
expose_php = Off
```

Then `X-Powered-By: PHP/8.4.27` disappears. `ServerTokens` does not touch this header. Restart Apache afterwards, PHP only reads php.ini when Apache starts.

This is hardening that makes known vulnerabilities harder to find, but it does not replace up to date software.
