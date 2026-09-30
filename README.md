<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="https://github.com/dovidee/ticketsystem/blob/main/assets/spillkrasj-wordmark-dark.svg">
    <img alt="SpillKrasj" src="https://github.com/dovidee/ticketsystem/blob/main/assets/spillkrasj-wordmark-dark.svg" width="600">
  </picture>
</p>

SpillKrasj er et ticketsystem hvor gamere kan laste opp .DMP-filer og skjermbilder for å feilsøke krasj i alle spill.

## Sprinter

| Sprint | Commit | Av | Hva |
|---|---|---|---|
| 1 | [`c50ec0f`](https://github.com/dovidee/ticketsystem/commit/c50ec0f4d9727cab576addad4bf1b5157ba4871a) | Erik | Første grensesnitt: hovedside, tickets, innboks og profil med testdata |
| 1 | [`1ef2675`](https://github.com/dovidee/ticketsystem/commit/1ef2675e75022846c13f3a615eabe2fb90f204bd) | Erik | README og slagord på hovedsiden ([PR #2](https://github.com/dovidee/ticketsystem/pull/2)) |
| 1 | [`e1a6a08`](https://github.com/dovidee/ticketsystem/commit/e1a6a083ceac9def1d7a08e2e4c629bbef62e3ca) | Paulius | Logo og favicon i `assets/`<br>Header og footer lastes med `require` fra `includes/`, testdata flyttet dit<br>`escape()` med `htmlspecialchars` i `funksjoner.php` for all utskrift ([PR #3](https://github.com/dovidee/ticketsystem/pull/3)) |
| 1 | [`1e86930`](https://github.com/dovidee/ticketsystem/commit/1e86930c00ad7a68f4b370f1123aef85c5147787) | Paulius | Logo i README, sentrert |
| 2 | [`af80769`](https://github.com/dovidee/ticketsystem/commit/af80769cc4735b26baa6ad1c02b8fc2f12dcf958) | Paulius | Midlertidig innlogging med cookie, registrering, tilbakestill passord og logg ut<br>Sider som krever innlogging sender deg til login<br>Profil med faner og valg av favorittspill (`data/spill.json`)<br>Kontaktskjema, henvendelser i innboksen for admin og support<br>Vilkår for bruk på norsk og engelsk<br>Nytt design på tickets og innboks ([PR #4](https://github.com/dovidee/ticketsystem/pull/4)) |
| 2 | [`6979678`](https://github.com/dovidee/ticketsystem/commit/6979678153155ba6adb8c274689a244ae9d5c505) | Paulius | Fast include-rekkefølge, så redirect alltid virker<br>Duplikater fjernet: `riktigPassord()`, felles meldingsboks og skjemalogo<br>Validering og makslengde på alle skjemafelt<br>Datafilene stengt for nettleseren og tatt ut av git |

## Milepæler

Bare store feil og sikkerhetshull som er lukket.

| Type | Milepæl | Sprint | Commit |
|---|---|---|---|
| Sikkerhet | **XSS lukket:** tickets og innboks skrev data rett ut, og testdataene inneholdt `<img onerror>`. All utskrift går nå gjennom `escape()` | 1 | [`e1a6a08`](https://github.com/dovidee/ticketsystem/commit/e1a6a083ceac9def1d7a08e2e4c629bbef62e3ca) |
| Sikkerhet | **Henvendelser lekket:** `data/henvendelser.json` med alle kontaktmeldinger kunne åpnes av hvem som helst i nettleseren. Stengt med `data/.htaccess` og `includes/.htaccess` | 2 | [`6979678`](https://github.com/dovidee/ticketsystem/commit/6979678153155ba6adb8c274689a244ae9d5c505) |
| Stabilitet | **Skjemaer kunne krasje siden:** `felt[]=x` i stedet for tekst ga TypeError (f.eks. `profil.php?fane[]=x`). Alle felt leses nå med `tekst()` | 2 | [`6979678`](https://github.com/dovidee/ticketsystem/commit/6979678153155ba6adb8c274689a244ae9d5c505) |
| Stabilitet | **Ingen makslengde:** kontaktskjemaet tok imot meldinger av alle størrelser rett inn i en fil. Alle felt har nå grenser (e-post 254, emne 150, melding 5000, bio 500, passord 72) | 2 | [`6979678`](https://github.com/dovidee/ticketsystem/commit/6979678153155ba6adb8c274689a244ae9d5c505) |

> **Sjekk:** `.htaccess` virker bare hvis Apache tillater det (`AllowOverride`). Åpne `/ticketsystem/data/henvendelser.json` i XAMPP og bekreft at du får 403.

## Gjenstår

- [ ] Ekte innlogging med sesjoner. Cookien `loggetinn=1` kan settes av hvem som helst
- [ ] Hashede passord (`password_hash()`), og fjerne `$standardPassord`
- [ ] Database: kontoer, profil, favorittspill og henvendelser lagres ikke per bruker ennå
- [ ] CSRF-token på skjemaene
- [ ] Grense på antall henvendelser (spam)
