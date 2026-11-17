# Todo

- [x] Hashed passwords (`password_hash()`), and remove `$standardPassord`
- [x] session_regenerate_id(true); against session fixation, add after login
- [x] Database (sprint 4): tickets, enquiries, favourite games and new password are only remembered in `$_SESSION` until the browser closes. Accounts and profile are not saved
- [x] Database: use `DATETIME`, not `TIMESTAMP`, for dates like `opprettet`. `TIMESTAMP` ends 2038-01-19 03:14:07 UTC (the year 2038 problem)
- [x] Database: `UNIQUE` on `epost` and a `_ci` collation, so it does not tell upper and lower case apart
- [x] Database: only save the fields we expect, one by one, never all of `$_POST` (mass assignment, e.g. `admin=1` added to the request)
- [ ] Never `unserialize()` on input from the user, use `json_decode()` (object injection)
- [ ] Real email for password reset (the link is written to `error.log` now)
- [ ] Set the expiry of the reset link back to 15 minutes (`900`, is `60` for testing)
- [x] Login compares email with `===`, so upper and lower case count
- [ ] Secure and SameSite on the session cookie when the site runs on HTTPS
- [ ] Limit on the number of enquiries (spam)
- [ ] Upload of .dmp and screenshots in New ticket
- [ ] Save profile (email) and notification choices (new password and bio from the profile page are saved in `$_SESSION` now)
- [ ] Log out other sessions when the password is changed or reset (`profile.php`, `new-password.php`). Now they survive the password change
- [ ] Good programming habits from chapter 7 (comments, PHPDoc, renaming, tests, error handling etc.)
- [x] Add classes
- [ ] Check for redundancy etc.

## Plan: crash reports

Synthetic CSV reports in place of .dmp files. The app never reads dumps. RuneLite and Rainbow Six Siege, 6 known error codes.

```
spill,feilkode,modul,sekunder_til_krasj
runelite,0xC0000005,jvm.dll,42
```

1. **Sprint 4:** table of known errors (game, error code, fix), and status on tickets (closed, reopened, escalated).
2. **Sprint 5:** upload CSV in New ticket, read with `fgetcsv()`, check the fields (known game, `0x` + 8 hex, seconds as a number).
3. **Match:** close the ticket with the fix (can be reopened). **No match:** escalate. Log the event and send an email.
