<p align="center">
  <img alt="SpillKrasj" src="assets/spillkrasj-logo.webp" width="480">
</p>

SpillKrasj er et ticketsystem hvor gamere kan laste opp .DMP-filer og skjermbilder for å feilsøke krasj i alle spill.

## Hvor ligger hva

PHP, HTML, CSS og JavaScript ligger i hver sin mappe. Ingen fil blander logikk og HTML.

| Mappe | Inneholder | Filtype |
|---|---|---|
| `/` (rot) | Sidene man åpner i nettleseren, f.eks. `profil.php`. **Bare PHP-logikk**: leser skjema, sjekker, lagrer, og tar til slutt med header, riktig HTML-fil og footer | `.php` |
| `src/` | Felles PHP-logikk: `oppsett.php` (lastes først på hver side), innlogging, `funksjoner.php` (escape, validering), lagring med fillås (`lagring.php`) | `.php` |
| `src/data/` | Testdata til databasen kommer: bruker, tickets, spill, innboks, vilkårtekst | `.php` |
| `views/layout/` | HTML som er lik på alle sider: `header.php`, `footer.php`, `navbar-logo.php`, `hero.php` | HTML med `<?= ?>` |
| `views/sider/` | HTML for hver side, samme navn som siden i roten | HTML med `<?= ?>` |
| `views/partials/` | Små biter som brukes flere steder: feilmeldinger, varsel (toast), Ny ticket-vinduet, skjemalogo | HTML med `<?= ?>` |
| `assets/css/` | `app.css` (farger og komponenter), `hero.css`, `navbar-logo.css` | `.css` |
| `assets/js/` | `app.js` (varsel, vinduer, meny), `hero.js` (3D-heroen), `navbar-logo.js` | `.js` |
| `assets/` | Logo, favicon, `covers/` (spillbilder), `models/` (3D-modeller til heroen) | bilder |
| `data/` | JSON-filene siden lagrer til mens den kjører (tatt ut av git) | `.json` |
| `design/` | Den opprinnelige HTML-malen for det nye designet, bare som referanse | `.html` |

`src/`, `views/` og `data/` er stengt for nettleseren med `.htaccess` (`Require all denied`).

Hvordan siden startes i XAMPP, testbrukeren og hva man kan gjøre med 3D-heroen står i `INFO.txt`.

**Farger:** paletten i `palette.info` står som OKLCH øverst i `assets/css/app.css`. Bright (gul/oransje) er hovedfargene, Opposite (rosa/fuchsia) brukes til feil og det som haster, Rare (grønn/lime) til det som gikk bra. Tailwind v4 bruker de samme OKLCH-verdiene i klasser som `text-yellow-400`.

**Spill:** Rainbow Six Siege, RuneLite, Dead by Daylight og GTA 6, fra `src/data/spill-data.php`. Samme liste brukes ved registrering og i Ny ticket. GTA 6 vises, men kan ikke velges før det er utgitt. Brukeren må ha minst ett spill.

## Sprinter

| Sprint | Commit | Av | Hva |
|---|---|---|---|
| 1 | [`c50ec0f`](https://github.com/dovidee/ticketsystem/commit/c50ec0f4d9727cab576addad4bf1b5157ba4871a) | Erik | Første grensesnitt: hovedside, tickets, innboks og profil med testdata |
| 1 | [`1ef2675`](https://github.com/dovidee/ticketsystem/commit/1ef2675e75022846c13f3a615eabe2fb90f204bd) | Erik | README og slagord på hovedsiden ([PR #2](https://github.com/dovidee/ticketsystem/pull/2)) |
| 1 | [`e1a6a08`](https://github.com/dovidee/ticketsystem/commit/e1a6a083ceac9def1d7a08e2e4c629bbef62e3ca) | Paulius | Logo og favicon i `assets/`<br>Header og footer lastes med `require` fra `includes/`, testdata flyttet dit<br>`escape()` med `htmlspecialchars` i `funksjoner.php` for all utskrift ([PR #3](https://github.com/dovidee/ticketsystem/pull/3)) |
| 1 | [`1e86930`](https://github.com/dovidee/ticketsystem/commit/1e86930c00ad7a68f4b370f1123aef85c5147787) | Paulius | Logo i README, sentrert |
| 2 | [`af80769`](https://github.com/dovidee/ticketsystem/commit/af80769cc4735b26baa6ad1c02b8fc2f12dcf958) | Paulius | Midlertidig innlogging med cookie, registrering, tilbakestill passord og logg ut<br>Sider som krever innlogging sender deg til login<br>Profil med faner og valg av favorittspill (`data/spill.json`)<br>Kontaktskjema, henvendelser i innboksen for admin og support<br>Vilkår for bruk på norsk og engelsk<br>Nytt design på tickets og innboks ([PR #4](https://github.com/dovidee/ticketsystem/pull/4)) |
| 2 | [`6979678`](https://github.com/dovidee/ticketsystem/commit/6979678153155ba6adb8c274689a244ae9d5c505) | Paulius | Fast include-rekkefølge, så redirect alltid virker<br>Duplikater fjernet: `riktigPassord()`, felles meldingsboks og skjemalogo<br>Validering og makslengde på alle skjemafelt<br>Datafilene stengt for nettleseren og tatt ut av git |
| 2 | *neste commit* | Paulius | Nytt mørkt design med fargene fra `palette.info` i OKLCH, ny logo, favicon og 3D-hero på hovedsiden<br>PHP, HTML, CSS og JavaScript delt i `src/`, `views/` og `assets/`, ingen HTML i sidene i roten<br>Ny ticket lagres, spillene er Rainbow Six Siege, RuneLite, Dead by Daylight og GTA 6 (låst til den er ute), minst ett spill<br>Lagring med fillås rundt hele lesing og skriving<br>Lange meldinger i innboksen holder seg inne i boksen, Personvern markeres i menyen<br>Sprinten i merket på hovedsiden regnes ut fra datoen, 3D-modellene krympet fra 55 MB til 2,7 MB |

## Milepæler

Bare store feil og sikkerhetshull som er lukket.

| Type | Milepæl | Sprint | Commit |
|---|---|---|---|
| Sikkerhet | **XSS lukket:** tickets og innboks skrev data rett ut, og testdataene inneholdt `<img onerror>`. All utskrift går nå gjennom `escape()` | 1 | [`e1a6a08`](https://github.com/dovidee/ticketsystem/commit/e1a6a083ceac9def1d7a08e2e4c629bbef62e3ca) |
| Sikkerhet | **Henvendelser lekket:** `data/henvendelser.json` med alle kontaktmeldinger kunne åpnes av hvem som helst i nettleseren. Stengt med `data/.htaccess` og `includes/.htaccess` | 2 | [`6979678`](https://github.com/dovidee/ticketsystem/commit/6979678153155ba6adb8c274689a244ae9d5c505) |
| Stabilitet | **Skjemaer kunne krasje siden:** `felt[]=x` i stedet for tekst ga TypeError (f.eks. `profil.php?fane[]=x`). Alle felt leses nå med `tekst()` | 2 | [`6979678`](https://github.com/dovidee/ticketsystem/commit/6979678153155ba6adb8c274689a244ae9d5c505) |
| Stabilitet | **Ingen makslengde:** kontaktskjemaet tok imot meldinger av alle størrelser rett inn i en fil. Alle felt har nå grenser (e-post 254, emne 150, melding 5000, bio 500, passord 72) | 2 | [`6979678`](https://github.com/dovidee/ticketsystem/commit/6979678153155ba6adb8c274689a244ae9d5c505) |
| Stabilitet | **Henvendelser forsvant (race condition):** `LOCK_EX` låste bare skrivingen, så samtidige innsendinger skrev over hverandre. Med 100 samtidige ble bare 16, 31 og 10 lagret. Nå låses filen fra lesing til skriving (`src/lagring.php`), og alle 100 lagres | 2 | *neste commit* |

> **Sjekk:** `.htaccess` virker bare hvis Apache tillater det (`AllowOverride`). Åpne `data/henvendelser.json`, `src/config.php` og `views/layout/header.php` under siden i XAMPP og bekreft at du får 403 på alle tre.

## Gjenstår

- [ ] Ekte innlogging med sesjoner. Cookien `loggetinn=1` kan settes av hvem som helst
- [ ] Hashede passord (`password_hash()`), og fjerne `$standardPassord`
- [ ] Database: kontoer, profil, favorittspill og henvendelser lagres ikke per bruker ennå
- [ ] CSRF-token på skjemaene
- [ ] Grense på antall henvendelser (spam)
- [ ] Opplasting av .dmp og skjermbilder i Ny ticket
- [ ] Lagre profil (e-post, bio), nytt passord og varslingsvalg
