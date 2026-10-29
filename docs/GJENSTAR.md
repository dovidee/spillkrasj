# Gjenstår

- [x] Hashede passord (`password_hash()`), og fjerne `$standardPassord`
- [x] session_regenerate_id(true); for sesjonsfiksering, legg til etter login
- [ ] Database (sprint 4): tickets, henvendelser, favorittspill og nytt passord huskes bare i `$_SESSION` til nettleseren lukkes. Kontoer og profil lagres ikke
- [ ] Database: bruk `DATETIME`, ikke `TIMESTAMP`, for datoer som `opprettet`. `TIMESTAMP` slutter 2038-01-19 03:14:07 UTC (år 2038-problemet)
- [ ] Database: `UNIQUE` på `epost` og en `_ci`-collation, så den ikke skiller mellom store og små bokstaver
- [ ] Database: lagre bare feltene vi forventer, ett og ett, aldri hele `$_POST` (mass assignment, f.eks. `admin=1` lagt til i forespørselen)
- [ ] Aldri `unserialize()` på input fra brukeren, bruk `json_decode()` (object injection)
- [ ] Ekte e-post for tilbakestilling av passord (lenken skrives til `error.log` nå)
- [ ] Sette utløpstiden på tilbakestillingslenken tilbake til 15 minutter (`900`, er `60` for testing)
- [x] Innlogging sammenligner e-post med `===`, så store og små bokstaver teller
- [ ] Secure og SameSite på sesjonscookien når siden kjører på HTTPS
- [ ] Grense på antall henvendelser (spam)
- [ ] Opplasting av .dmp og skjermbilder i Ny ticket
- [ ] Lagre profil (e-post) og varslingsvalg (nytt passord og bio fra profilsiden lagres nå i `$_SESSION`)
- [ ] Logge ut andre sesjoner når passordet endres eller tilbakestilles (`profile.php`, `new-password.php`). Nå overlever de passordbyttet
- [ ] Gode programmeringsvaner fra kapittel 7 (kommentarer, PHPDoc, omdøping, tester, feilhåndtering osv.)
- [x] Legge til klasser
- [ ] Sjekke for redundans osv.

## Plan: krasjrapporter

Syntetiske CSV-rapporter i stedet for .dmp-filer. Appen leser aldri dumper. RuneLite og Rainbow Six Siege, 6 kjente feilkoder.

```
spill,feilkode,modul,sekunder_til_krasj
runelite,0xC0000005,jvm.dll,42
```

1. **Sprint 4:** tabell med kjente feil (spill, feilkode, løsning), og status på saker (lukket, gjenåpnet, eskalert).
2. **Sprint 5:** last opp CSV i Ny ticket, les med `fgetcsv()`, sjekk feltene (kjent spill, `0x` + 8 hex, sekunder som tall).
3. **Treff:** lukk saken med løsningen (kan gjenåpnes). **Ingen treff:** eskaler. Logg hendelsen og send e-post.
