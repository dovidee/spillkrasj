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

   Paste the key into `SECRET_KEY`, and never leave it empty. Put your own test inbox in `MAIL_REDIRECT_TO` before you turn on email.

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
- sendmail in XAMPP with an SMTP account, for email. See [Email](docs/ARCHITECTURE.md#11-email).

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
- **Wipe everything:** run `DROP DATABASE spillkrasj;` in phpMyAdmin as root, run the SQL from step 3 again, delete `includes/installed.lock` and open the site.

</details>

<details>
<summary>Try it: a walkthrough for each role</summary>

**As a user (mika):**

1. Go to **Spill**, choose RuneLite and press **Ny sak**.
2. Save this in a text file named `runelite.dmp`, and drop it in the striped box:

   ```
   spill,feilkode,modul,sekunder_til_krasj
   runelite,0xC0000005,jvm.dll,42
   ```

   This is a known crash, so `spillkrasj` replies with the fix and closes the ticket. With **E-postvarsling ved svar på en sak** on under **Profil**, **Varsler**, the reply also arrives by email.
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

**Reset a password:** request a new link on password-reset.php. The link is sent by email and lasts 15 minutes. Open the link in the same browser.

</details>

## What is inside

- **Tickets:** upload a `.dmp` file or a screenshot, and talk to customer support in a thread.
- **The bot:** knows the fix for known crashes, and closes the ticket.
- **[KrasjQL](docs/ARCHITECTURE.md#8-krasjql):** a search field for customer support, for example `SPILL rl STS åpen`.
- **Innboks and [email](docs/ARCHITECTURE.md#11-email):** escalated tickets and new replies.
- **Admin:** newsletter, [backup](docs/ARCHITECTURE.md#13-backup) and [event log](docs/ARCHITECTURE.md#12-event-log).

## For developers

<details>
<summary>Code standard</summary>

The rules are in [docs/STANDARD.md](docs/STANDARD.md) and [docs/COMMENTS.md](docs/COMMENTS.md). The most important:

- Database columns, form fields and text the user sees are in Norwegian. Function names, helper variables, comments and file names are in English.
- A function is named after what it returns. `emailErrors()` returns a list of errors.
- Prepared statements with `?` and `execute([...])`. No `bindValue()`, `bindParam()` or `declare(strict_types=1)`.
- The order at the top of a page is `db.inc.php`, `requireLogin()`, `checkCsrf()`, and finally the view.
- Lines under 80 characters in the PHP code, and no closing `?>` in pure PHP files.

The look follows [docs/PALETTE.md](docs/PALETTE.md): the colours, the terminal fonts and the CRT style.

</details>

<details>
<summary>Resources and credits</summary>

- **Database:** `spillkrasj`, with the user `app_user` that only has SELECT, INSERT, UPDATE, DELETE and CREATE on this one database. `backup_user` has SELECT for the backup, and CREATE and INSERT for the restore.
- **3D models:** in `frontend/models/`. If a model is missing, the cover image is shown instead.
  - "[Rainbow Six Siege Drone](https://sketchfab.com/3d-models/rainbow-six-siege-drone-5cffa9976be44592862a239531bb39a5)" by [Shadow The Fox](https://sketchfab.com/SFDVRC), [CC BY 4.0](http://creativecommons.org/licenses/by/4.0/)
  - "[runescape_WizardHat](https://sketchfab.com/3d-models/runescape-wizardhat-346375f313b44d5086cc552f9d3d1b68)" by [Mahli](https://sketchfab.com/Mahli), [CC BY 4.0](http://creativecommons.org/licenses/by/4.0/)
  - "[Dead by Daylight - The Legion Mask \[Print\]](https://sketchfab.com/3d-models/dead-by-daylight-the-legion-mask-print-390808f9aab14dcab7125c6c4dfe32cd)" by [Halsely](https://sketchfab.com/Halsely_), [CC BY-NC 4.0](http://creativecommons.org/licenses/by-nc/4.0/), non-commercial use only
- **Fonts (Google Fonts):** Share Tech Mono, VT323 and JetBrains Mono.

</details>

## Read more

[System architecture](docs/ARCHITECTURE.md), [project structure](docs/ARCHITECTURE.md#5-project-structure), [database](docs/ARCHITECTURE.md#6-database), [security](docs/ARCHITECTURE.md#14-security) and [hardening for production](docs/ARCHITECTURE.md#15-hardening-for-production).
