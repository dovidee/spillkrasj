# Kodestandard og feil fra sprint 4
Bestemt 13. nov 2026 under arbeidet med `sprint4`. Gjelder også her.
Ved konflikt om kommentarer og docblocks gjelder KOMMENTAR.md.

## Navngivning
- En verdi som er en databasekolonne eller et skjemafelt bruker nøyaktig det ordet overalt: `$navn`, `$_POST["navn"]`, `$_SESSION["navn"]`, `$rolle`, `$epost`, `$passord`. Aldri et engelsk synonym (`$name`, `$role`).
- Alt annet er engelsk: funksjonsnavn, hjelpevariabler, kommentarer, URL-parametre.
- Tekst som brukeren ser er norsk.
- Navnet sier hva funksjonen returnerer. En funksjon som returnerer en liste med feil heter `emailErrors()`, ikke `validateEmail()`.
- Sjekk om en kolonne eller et skjemafelt allerede har et navn for tingen før du finner på et nytt.

## Database
- `?` som plassholder og `execute([$a, $b])`.
- Ikke `bindValue()` eller `bindParam()`.
- Ikke `declare(strict_types=1)`.

## Sider og include-filer
- Rekkefølge øverst i en side: `db.inc.php`, så `requireLogin()`, så `checkCsrf()`, så header.
- Alt som sender header eller statuskode kjører før første utskrift. `header()` følges av `exit`.
- En side som tar imot POST kaller `checkCsrf()` selv og har `csrfField()` i skjemaet. Ingen skjult sjekk i en fellesfil.
- Header laster `db.inc.php` selv, slik at en ny side virker med bare header og footer.
- Handlere lastes direkte i siden med `require`, ikke via en variabel som footer leser.
- Innlogget er definert ett sted, `isLoggedIn()`. Sider leser ikke sesjonsnøkler for å avgjøre det selv.
- Kode som hører sammen ligger i samme fil. All validering i `validation.inc.php`, ikke delt mellom filer.
- Samme kodeblokk i to filer blir en funksjon.

## Sikkerhet og feil
- Sesjonscookie og andre cookies har `SameSite=Strict` og `httponly`.
- Sjekk `is_string()` på input før `trim()` og oppslag, en tabell i URL eller skjema skal ikke krasje siden.
- Databasefeil logges med `error_log()`, brukeren får en generell melding.
- Ingen PIN på oppsettet. Oppsettet låses med en låsfil, og meldingen sier hvilken fil som må slettes.

## Stil
- Behold kommentarene mine ordrett når kode flyttes eller skrives om.
- Kommentarer er hele setninger med komma, uten kolon.
- Linjer under 80 tegn. Ingen avsluttende `?>` i rene PHP-filer.
- `===`, doble anførselstegn rundt nøkler, `if (` med mellomrom.
- `.gitignore` har `*.sql`, låsfilen og lokale konfigurasjonsfiler.

## Arbeidsmåte
- Gjør fiksen i filene når jeg har sagt at jeg vil ha den. Ikke beskriv den og spør.
- Velg den enkleste formen jeg kan skrive selv på eksamen og i livekoding.
- Si fra når en endring gir en avhengighet som ikke synes i filen jeg ser på.
- Si hva som ikke er testet.

## Feil Claude gjorde
- Beskrev en fiks med linjenummer i stedet for å gjøre den.
- Ga sesjonsnøklene engelske navn (`name`, `role`) mens kolonnene het `navn` og `rolle`. Siden krasjet med "Undefined array key" på en sesjon som allerede fantes. Testet bare med fersk innlogging.
- Skrev om kommentarene mine til egen stil med kolon.
- La passordreglene i `security.inc.php` mens resten av valideringen lå i `register.inc.php`.
- La `declare(strict_types=1)` i alle filer, også footer uten kode, og `bindValue()` med typer. Mer komplisert enn nødvendig.
- Flyttet CSRF-sjekken til `db.inc.php` og fjernet `db.inc.php` fra header. Sidene fikk skjulte avhengigheter.
- Slettet sesjoner stille i `db.inc.php` for å skjule feilen med sesjonsnøklene.
- Kalte funksjoner `validate...()` selv om de returnerte en feilliste, så `if (validateEmail(...))` ble sann ved feil.
- Skjulte `mysqldump`-feilen i loggen på en side bare admin ser.
- Meldte "ingen rester" etter et søk som hoppet over filer i `.gitignore`. Les slike filer direkte.
