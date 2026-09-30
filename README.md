<p align="center">
  <img alt="SpillKrasj" src="frontend/spillkrasj-logo.webp" width="480">
</p>

SpillKrasj er et ticketsystem hvor gamere kan laste opp .DMP-filer og skjermbilder for å feilsøke krasj i alle spill.

## Hvor ligger hva

PHP og frontend er skilt: `frontend/` har ingen PHP, bare CSS, JavaScript og bilder.

| Mappe | Inneholder | Filtype |
|---|---|---|
| `/` (rot) | Sidene man åpner i nettleseren, f.eks. `profil.php`. **Bare PHP**: leser skjemaet, sjekker det, husker det i `$_SESSION`, og tar til slutt med `visning/header.php`, `visning/sider/<samme navn>.php` og `visning/footer.php` | `.php` |
| `includes/` | Felles PHP for alle sidene: `oppsett.php` (lastes først på hver side), `funksjoner.php` (konstanter, escape, validering), `auth.php`, `krev-innlogging.php` | `.php` |
| `includes/data/` | Testdata til databasen kommer: bruker, tickets, spill, innboks, vilkårtekst | `.php` |
| `visning/` | PHP-filer som skriver ut HTML-en, med `<?= ?>`, `foreach` og `if` (som gangetabellen i kapittel 4): `header.php`, `footer.php`, `feilmeldinger.php`, `toast.php`, `skjema-logo.php`, `ny-ticket-modal.php` | `.php` |
| `visning/sider/` | HTML-en for hver side, samme navn som siden i roten | `.php` |
| `frontend/` | **Ingen PHP.** `hero.html` (3D-heroen), `navbar-logo.html` (logoen), `css/`, `js/`, logo, favicon, `covers/` (spillbilder), `models/` (3D-modeller til heroen) | CSS, JS, bilder |

`includes/` og `visning/` er stengt for nettleseren med `.htaccess` (`Require all denied`). `frontend/` er åpen, så nettleseren får hentet CSS, JS og bilder.

Hvordan siden startes i XAMPP, testbrukeren og hva man kan gjøre med 3D-heroen står i `INFO.txt`.

**Farger:** paletten i `palette.info` står som OKLCH øverst i `frontend/css/app.css`. Bright (gul/oransje) er hovedfargene, Opposite (rosa/fuchsia) brukes til feil og det som haster, Rare (grønn/lime) til det som gikk bra. Tailwind v4 bruker de samme OKLCH-verdiene i klasser som `text-yellow-400`.

**Spill:** Rainbow Six Siege, RuneLite, Dead by Daylight og GTA 6, fra `includes/data/spill-data.php`. Samme liste brukes ved registrering og i Ny ticket. GTA 6 vises, men kan ikke velges før det er utgitt. Brukeren må ha minst ett spill.

## Sprinter

| Sprint | Commit | Av | Hva |
|---|---|---|---|
| 1 | [`c50ec0f`](https://github.com/dovidee/ticketsystem/commit/c50ec0f4d9727cab576addad4bf1b5157ba4871a) | Erik | Første grensesnitt: hovedside, tickets, innboks og profil med testdata |
| 1 | [`1ef2675`](https://github.com/dovidee/ticketsystem/commit/1ef2675e75022846c13f3a615eabe2fb90f204bd) | Erik | README og slagord på hovedsiden ([PR #2](https://github.com/dovidee/ticketsystem/pull/2)) |
| 1 | [`e1a6a08`](https://github.com/dovidee/ticketsystem/commit/e1a6a083ceac9def1d7a08e2e4c629bbef62e3ca) | Paulius | Logo og favicon i `assets/`<br>Header og footer lastes med `require` fra `includes/`, testdata flyttet dit<br>`escape()` med `htmlspecialchars` i `funksjoner.php` for all utskrift ([PR #3](https://github.com/dovidee/ticketsystem/pull/3)) |
| 1 | [`1e86930`](https://github.com/dovidee/ticketsystem/commit/1e86930c00ad7a68f4b370f1123aef85c5147787) | Paulius | Logo i README, sentrert |
| 2 | [`af80769`](https://github.com/dovidee/ticketsystem/commit/af80769cc4735b26baa6ad1c02b8fc2f12dcf958) | Paulius | Midlertidig innlogging med cookie, registrering, tilbakestill passord og logg ut<br>Sider som krever innlogging sender deg til login<br>Profil med faner og valg av favorittspill (`data/spill.json`)<br>Kontaktskjema, henvendelser i innboksen for admin og support<br>Vilkår for bruk på norsk og engelsk<br>Nytt design på tickets og innboks ([PR #4](https://github.com/dovidee/ticketsystem/pull/4)) |
| 2 | [`6979678`](https://github.com/dovidee/ticketsystem/commit/6979678153155ba6adb8c274689a244ae9d5c505) | Paulius | Fast include-rekkefølge, så redirect alltid virker<br>Duplikater fjernet: `riktigPassord()`, felles meldingsboks og skjemalogo<br>Validering og makslengde på alle skjemafelt<br>Datafilene stengt for nettleseren og tatt ut av git |
| 2 | *neste commit* | Paulius | Nytt mørkt design med fargene fra `palette.info` i OKLCH, ny logo, favicon og 3D-hero på hovedsiden<br>Ren PHP i roten og `includes/`, HTML-en i `visning/`, CSS, JavaScript og bilder i `frontend/` (ingen PHP der)<br>Ny ticket, henvendelser og favorittspill huskes i `$_SESSION`, spillene er Rainbow Six Siege, RuneLite, Dead by Daylight og GTA 6 (låst til den er ute), minst ett spill<br>Lange meldinger i innboksen holder seg inne i boksen, Personvern markeres i menyen<br>Sprinten i merket på hovedsiden regnes ut fra datoen, 3D-modellene krympet fra 55 MB til 2,7 MB |

## Milepæler

Bare store feil og sikkerhetshull som er lukket.

| Type | Milepæl | Sprint | Commit |
|---|---|---|---|
| Sikkerhet | **XSS lukket:** tickets og innboks skrev data rett ut, og testdataene inneholdt `<img onerror>`. All utskrift går nå gjennom `escape()` | 1 | [`e1a6a08`](https://github.com/dovidee/ticketsystem/commit/e1a6a083ceac9def1d7a08e2e4c629bbef62e3ca) |
| Sikkerhet | **Henvendelser lekket:** `data/henvendelser.json` med alle kontaktmeldinger kunne åpnes av hvem som helst i nettleseren. Stengt med `data/.htaccess` og `includes/.htaccess` | 2 | [`6979678`](https://github.com/dovidee/ticketsystem/commit/6979678153155ba6adb8c274689a244ae9d5c505) |
| Stabilitet | **Skjemaer kunne krasje siden:** `felt[]=x` i stedet for tekst ga TypeError (f.eks. `profil.php?fane[]=x`). Alle felt leses nå med `tekst()` | 2 | [`6979678`](https://github.com/dovidee/ticketsystem/commit/6979678153155ba6adb8c274689a244ae9d5c505) |
| Stabilitet | **Ingen makslengde:** kontaktskjemaet tok imot meldinger av alle størrelser rett inn i en fil. Alle felt har nå grenser (e-post 254, emne 150, melding 5000, bio 500, passord 72) | 2 | [`6979678`](https://github.com/dovidee/ticketsystem/commit/6979678153155ba6adb8c274689a244ae9d5c505) |

> **Sjekk:** `.htaccess` virker bare hvis Apache tillater det (`AllowOverride`). Åpne `includes/funksjoner.php` og `visning/header.php` under siden i XAMPP og bekreft at du får 403 på begge.

## Gjenstår

- [x] Ekte innlogging med sesjoner. Cookien `loggetinn=1` kunne settes av hvem som helst, nå ligger den i `$_SESSION`
- [ ] Hashede passord (`password_hash()`), og fjerne `$standardPassord`
- [ ] Database (sprint 4): tickets, henvendelser og favorittspill huskes bare i `$_SESSION` til nettleseren lukkes. Kontoer og profil lagres ikke
- [x] CSRF-token på skjemaene (lages og sjekkes i `includes/oppsett.php`, feltet skrives med `csrfFelt()`)
- [ ] Grense på antall henvendelser (spam)
- [ ] Opplasting av .dmp og skjermbilder i Ny ticket
- [ ] Lagre profil (e-post, bio), nytt passord og varslingsvalg
