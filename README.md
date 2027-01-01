<p align="center">
  <img alt="SpillKrasj" src="frontend/spillkrasj-logo.webp" width="480">
</p>

# SpillKrasj

SpillKrasj is a ticket system where gamers can upload .DMP files and screenshots to troubleshoot crashes in any game. This version uses synthetic crash reports as CSV rows in place of real .DMP files. IS-115, autumn 2026.

Drop in a crash report, and if the crash is known, the bot `spillkrasj` replies with the fix and closes the ticket. If not, customer support takes over.

The interface is in Norwegian. Buttons and menus below are written as they appear on screen.

## Setup from scratch

Needs XAMPP with **PHP 8.4 or newer**. The full list is under **Minimum requirements** further down. You do five things, and the only file you edit is the settings file in step 2.

1. Put the folder in `C:\xampp\htdocs\spillkrasj\`. Open the XAMPP Control Panel and press **Start** on both Apache and MySQL.
2. Create the settings file `includes/config.local.inc.php`. It is not in git, and the site does not start without it. Open PowerShell, copy the example file and make your own key:

   ```powershell
   cd C:\xampp\htdocs\spillkrasj\includes
   copy config.example.inc.php config.local.inc.php
   C:\xampp\php\php.exe -r "echo bin2hex(random_bytes(32));"
   ```

   Open `config.local.inc.php` in an editor and fill in:

   | Setting | Value |
   |---|---|
   | `SECRET_KEY` | The key you just made. Never leave it empty, because it signs the password reset links |
   | `MAIL_REDIRECT_TO` | Your own test inbox. Can stay empty until you turn on email |
   | `SITE_URL` | Change it only if the site has another address than `http://localhost/spillkrasj/` |
   | `DB_PASS` | Change it only if you change the password for `app_user` in step 3 |

3. Create the database and the database user. Open http://localhost/phpmyadmin, choose the **SQL** tab, paste this and press **Go**:

   ```sql
   CREATE DATABASE spillkrasj CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER IF NOT EXISTS 'app_user'@'localhost' IDENTIFIED BY 'donotuseinproduction949';
   GRANT SELECT, INSERT, UPDATE, DELETE, CREATE ON `spillkrasj`.* TO 'app_user'@'localhost';
   CREATE USER IF NOT EXISTS 'backup_user'@'localhost' IDENTIFIED BY 'donotuseinproduction949';
   GRANT SELECT, CREATE, INSERT ON `spillkrasj`.* TO 'backup_user'@'localhost';
   FLUSH PRIVILEGES;
   ```

4. Open http://localhost/spillkrasj/ and choose **Initialiser databasen**. It creates the 12 tables and the demo data, and sends you on to the login.
5. Log in. All demo users have the password `admin`.

| Email | Role | Sees |
|---|---|---|
| `mika@example.com`, `nora@example.com` | bruker | Only their own tickets |
| `lukas@spillkrasj.no` | t1 | All tickets, KrasjQL |
| `elias@spillkrasj.no` | t2 | All tickets, gets escalated tickets in the inbox |
| `admin@spillkrasj.no` | admin | Everything, can delete replies and block users |

<details>
<summary>Minimum requirements</summary>

- XAMPP with **PHP 8.4 or newer**, because `mb_trim()` arrived in 8.4.
- Apache and MySQL (MariaDB) from XAMPP.
- The PHP extensions mbstring, pdo_mysql and gd. If gd is off, remove the `;` in front of `extension=gd` in `C:\xampp\php\php.ini` and restart Apache. gd scales down screenshots and profile pictures.
- Internet access in the browser. Tailwind and the fonts are loaded from the web.
- Internet access for Apache. The player count on the front page comes from the Steam Web API.
- sendmail in XAMPP with an SMTP account, for email. See **Email** under System architecture.

</details>

<details>
<summary>What the setup does, and the settings</summary>

The other choice on the first visit, **Gjenopprett fra sikkerhetskopi**, reads in `C:\ProgramData\SpillKrasj\spillkrasj.sql`. Each step is shown in the status log on the start screen.

The settings are in `includes/config.local.inc.php`, the copy you made in step 2: your key, the address `http://localhost/spillkrasj/`, the database password from step 3, `DATA_DIR` (`C:\ProgramData\SpillKrasj`, where backups, uploaded files and the event log are stored) and `MAIL_REDIRECT_TO`. `includes/config.local.cnf` holds the login for `backup_user`, which `mysqldump` and `mysql` read. `config.local.inc.php` is in .gitignore, so your key and inbox stay on your machine. `config.local.cnf` is in git with the demo password from step 3. Use a new password in production.

The setup locks itself with the file `includes/installed.lock`, so it only runs once.

</details>

<details>
<summary>Troubleshooting and starting over</summary>

The start screen says what is wrong. The details are in `C:\xampp\apache\logs\error.log`.

| The start screen says | Do this |
|---|---|
| Kunne ikke koble til databasen | Check that MySQL is started in XAMPP and that the SQL in step 3 has been run. If you already had `app_user` with a different password, put that password in `DB_PASS` in includes/config.local.inc.php. |
| Oppsettet stoppet | `app_user` probably lacks `CREATE` on the database. Run the `GRANT` line from step 3 again. |

**Starting over:**

- **Run the setup again:** delete `includes/installed.lock` and open http://localhost/spillkrasj/. Existing tables are kept, and demo data is only inserted when the user table is empty.
- **Upgrade an older database:** tables made before file upload, email and profile pictures were added lack four columns, and the setup does not change existing tables. Run this in phpMyAdmin as root. Existing data is kept:

  ```sql
  ALTER TABLE swx_brukere
      ADD COLUMN IF NOT EXISTS varsel_svar TINYINT(1) NOT NULL DEFAULT 1,
      ADD COLUMN IF NOT EXISTS nyhetsbrev TINYINT(1) NOT NULL DEFAULT 0,
      ADD COLUMN IF NOT EXISTS profilbilde VARCHAR(40) NULL;
  ALTER TABLE swx_saker
      ADD COLUMN IF NOT EXISTS vedlegg_fil VARCHAR(40) NULL AFTER vedlegg;
  ```

- **Wipe everything:** run `DROP DATABASE spillkrasj;` in phpMyAdmin as root, run the SQL from step 3 again, delete `includes/installed.lock` and open the site.

</details>

## Try it

**As a user (mika):**

1. Go to **Spill**, choose RuneLite and press **Ny sak**.
2. Save `runelite,0xC0000005,jvm.dll,42` in a text file named `runelite.dmp`, and drop it in the striped box. This is a known crash, so `spillkrasj` replies with the fix and closes the ticket. With **E-postvarsling ved svar på en sak** on under **Profil**, **Varsler**, the reply also arrives by email.
3. Press **Gjenåpne saken** to open it again.
4. Create another ticket with a PNG or JPEG screenshot. It has no error code until customer support fills it in.
5. Open the ticket and press the attachment to download it, or **Eksport** to download the ticket as CSV.
6. Under **Profil**, press the round profile picture to upload a new one. It is scaled down to 500 x 500 pixels.

**As customer support (lukas):**

1. Go to **Saker**, choose Rainbow Six Siege and use the KrasjQL field at the top. The three buttons below the field are ready-made examples.
2. Run `SPILL r6 TKT 1`. Press **Endre sak**, add elias (T2) as assignee and set the status to Eskalert. Eskalert is greyed out until a T2 is on the ticket.
3. Log in as elias. The notification is in **Innboks**, with a button straight to the ticket.
4. Open a ticket and press **Endre sak** under the profile picture to set status, priority, error code and assignees, or to lock the ticket.

**As admin:** open a ticket to delete a reply, or press a username to see the profile, block the user or change the role. **Admin** in the menu has the newsletter, **Sikkerhetskopi av database** and the 20 newest events in the log.

**Reset a password:** request a new link on password-reset.php. The link is sent by email and lasts 60 seconds. Open the link in the same browser.

## What is inside

**Tickets.** A ticket takes a `.dmp` file or a screenshot, and becomes a thread where the user and customer support reply to each other. It can be exported as CSV.

**The bot.** Looks up the game, error code and module among the known crashes.

**KrasjQL.** A search field for customer support. `SPILL r6 TKT 1` opens a ticket, `SPILL rl STS åpen` filters the list.

**Innboks and email.** Escalated tickets land in the T2 inbox, and replies can also arrive by email.

**Admin.** Newsletter, database backup and the newest events in the log.

**Roles:** `hasRole()` and `isStaff()` in security.inc.php check the role where the action happens.

- **Bruker:** sees and replies only to their own tickets, and can reopen a closed ticket.
- **T1 and T2:** see all tickets, change status, priority, error code and assignees, and can lock a ticket.
- **Admin:** the same, and can delete replies and block users.

## System architecture

PHP and frontend are separate. Each page in the root reads the form, checks it, saves to the database, and finally includes the view. Data flow diagrams are in [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md).

<details>
<summary>Project structure</summary>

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

</details>

<details>
<summary>Database</summary>

12 InnoDB tables with the prefix `swx_`, created in includes/setup.inc.php. The tables follow third normal form.

| Table | Contains |
|---|---|
| `swx_brukere`, `swx_roller` | The users, and one role per user (bruker, t1, t2, admin, bot) |
| `swx_spill`, `swx_bruker_spill` | The games with aliases (r6, rl, dbd), and which games a user has chosen |
| `swx_feilkoder`, `swx_moduler`, `swx_krasj` | One row from a crash report: `spill,feilkode,modul,sekunder_til_krasj` |
| `swx_kjente_krasj` | The fix for a known crash (game, error code and module) |
| `swx_saker`, `swx_sak_ansvarlige`, `swx_innlegg` | The ticket, the support staff working on it, and the posts in the thread |
| `swx_innboks` | Notifications to a user (`varsel`) and messages from Kontakt oss (`henvendelse`) |

</details>

<details>
<summary>KrasjQL</summary>

The search field on tickets.php for customer support. With `TKT` the command opens that one ticket, without it the command filters the list.

```
SPILL r6 UNN C5     filters on game and error code
SPILL rl STS åpen   filters on status
SPILL r6 TKT 1      opens ticket 1
```

`STS` takes åpen, behandles, eskalert or lukket. Error codes and modules must already exist in the database.

</details>

<details>
<summary>Crash report and bot</summary>

A new ticket takes either a `.dmp` file or a screenshot (PNG or JPEG), at most 2 MB. The `.dmp` file holds one row `spill,feilkode,modul,sekunder_til_krasj`. If the game, error code and module are in `swx_kjente_krasj`, `spillkrasj` replies with the fix and closes the ticket.

</details>

<details>
<summary>Files</summary>

Only the extensions `.dmp`, `.png`, `.jpg` and `.jpeg` are accepted (an allowlist). Screenshots and profile pictures are drawn again with gd, at most 1280 and 500 pixels on the longest side, so anything hidden in the image is not kept. Every file gets a random name and is saved in `C:\ProgramData\SpillKrasj\vedlegg`, outside the web root. attachment.php and avatar.php send the file only to a logged in user, and an attachment only to the owner of the ticket or to staff, with `Content-Disposition: attachment` and `X-Content-Type-Options: nosniff`.

export.php gives one ticket as CSV with `;` as separator and a UTF-8 BOM, so Excel shows æ, ø and å. Values that start with `=`, `+`, `-` or `@` are made harmless with `csvSafeValue()`, so Excel does not run them as formulas.

</details>

<details>
<summary>Email</summary>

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

</details>

<details>
<summary>Event log</summary>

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

</details>

<details>
<summary>Backup</summary>

Admin takes a backup from **Admin**. `createBackup()` runs `mysqldump` and writes two files in `C:\ProgramData\SpillKrasj\`, outside the web root, so the browser can never fetch them:

| File | Content |
|---|---|
| `spillkrasj.sql` | The whole database as SQL |
| `spillkrasj.checksum` | The checksum from `CHECKSUM TABLE` for each table |

Restore: wipe the database as in **Troubleshooting and starting over**, open the site and choose **Gjenopprett fra sikkerhetskopi**. `restoreBackup()` reads the same file in with `mysql` and compares the checksums.

`mysqldump` and `mysql` are taken from PATH. If they are not there, `C:\xampp\mysql\bin\` is used.

Each backup overwrites the previous one. The 3-2-1 rule (three copies, two media, one off site) and scheduled tasks are not included, because they are outside the scope of the project.

</details>

## Security

Every form has a one-time CSRF token, all SQL uses prepared statements, passwords are hashed with Argon2id, and uploaded files are stored outside the web root.

<details>
<summary>Each measure and its OWASP category</summary>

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

</details>

<details>
<summary>Hardening for production</summary>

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

</details>

## Code standard

The rules are in [docs/STANDARD.md](docs/STANDARD.md) and [docs/COMMENTS.md](docs/COMMENTS.md). The most important:

- Database columns, form fields and text the user sees are in Norwegian. Function names, helper variables, comments and file names are in English.
- A function is named after what it returns. `emailErrors()` returns a list of errors.
- Prepared statements with `?` and `execute([...])`. No `bindValue()`, `bindParam()` or `declare(strict_types=1)`.
- The order at the top of a page is `db.inc.php`, `requireLogin()`, `checkCsrf()`, and finally the view.
- Lines under 80 characters in the PHP code, and no closing `?>` in pure PHP files.

The look follows [docs/PALETTE.md](docs/PALETTE.md): the colours, the terminal fonts and the CRT style.

## Resources

- **Database:** `spillkrasj`, with the user `app_user` that only has SELECT, INSERT, UPDATE, DELETE and CREATE on this one database. `backup_user` has SELECT for the backup, and CREATE and INSERT for the restore.
- **Remaining work:** [docs/TODO.md](docs/TODO.md).
- **3D models:** in `frontend/models/`. If a model is missing, the cover image is shown instead.
  - "[Rainbow Six Siege Drone](https://sketchfab.com/3d-models/rainbow-six-siege-drone-5cffa9976be44592862a239531bb39a5)" by [Shadow The Fox](https://sketchfab.com/SFDVRC), [CC BY 4.0](http://creativecommons.org/licenses/by/4.0/)
  - "[runescape_WizardHat](https://sketchfab.com/3d-models/runescape-wizardhat-346375f313b44d5086cc552f9d3d1b68)" by [Mahli](https://sketchfab.com/Mahli), [CC BY 4.0](http://creativecommons.org/licenses/by/4.0/)
  - "[Dead by Daylight - The Legion Mask \[Print\]](https://sketchfab.com/3d-models/dead-by-daylight-the-legion-mask-print-390808f9aab14dcab7125c6c4dfe32cd)" by [Halsely](https://sketchfab.com/Halsely_), [CC BY-NC 4.0](http://creativecommons.org/licenses/by-nc/4.0/), non-commercial use only
- **Fonts (Google Fonts):** Share Tech Mono, VT323 and JetBrains Mono.
