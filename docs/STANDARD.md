# Code standard and mistakes from sprint 4
Decided 13 Nov 2026 while working on `sprint4`. Applies here too.
If comments and docblocks conflict, COMMENTS.md applies.

## Naming
- A value that is a database column or a form field uses exactly that word everywhere: `$navn`, `$_POST["navn"]`, `$_SESSION["navn"]`, `$rolle`, `$epost`, `$passord`. Never an English synonym (`$name`, `$role`).
- Everything else is English: function names, helper variables, comments, URL parameters.
- Text the user sees is Norwegian.
- The name says what the function returns. A function that returns a list of errors is called `emailErrors()`, not `validateEmail()`.
- Check whether a column or form field already has a name for the thing before you invent a new one.

## Database
- `?` as placeholder and `execute([$a, $b])`.
- No `bindValue()` or `bindParam()`.
- No `declare(strict_types=1)`.

## Pages and include files
- Order at the top of a page: `db.inc.php`, then `requireLogin()`, then `checkCsrf()`, then header.
- Everything that sends a header or status code runs before the first output. `header()` is followed by `exit`.
- A page that accepts POST calls `checkCsrf()` itself and has `csrfField()` in the form. No hidden check in a shared file.
- Header loads `db.inc.php` itself, so a new page works with only header and footer.
- Handlers are loaded directly in the page with `require`, not via a variable that footer reads.
- Logged in is defined in one place, `isLoggedIn()`. Pages do not read session keys to decide it themselves.
- Code that belongs together is in the same file. All validation in `validation.inc.php`, not split between files.
- The same code block in two files becomes a function.

## Security and errors
- Session cookie and other cookies have `SameSite=Strict` and `httponly`.
- Check `is_string()` on input before `trim()` and lookups, an array in the URL or form must not crash the page.
- Database errors are logged with `error_log()`, the user gets a generic message.
- No PIN on the setup. The setup is locked with a lock file, and the message says which file must be deleted.

## Style
- Keep my comments word for word when code is moved or rewritten.
- Comments are full sentences with commas, without colons.
- Lines under 80 characters. No closing `?>` in pure PHP files.
- `===`, double quotes around keys, `if (` with a space.
- `.gitignore` has `*.sql`, the lock file and local configuration files.

## Way of working
- Make the fix in the files when I have said I want it. Do not describe it and ask.
- Choose the simplest form I can write myself at the exam and in live coding.
- Say so when a change creates a dependency that is not visible in the file I am looking at.
- Say what has not been tested.

## Mistakes Claude made
- Described a fix with line numbers instead of making it.
- Gave the session keys English names (`name`, `role`) while the columns were called `navn` and `rolle`. The page crashed with "Undefined array key" on a session that already existed. Only tested with a fresh login.
- Rewrote my comments into its own style with colons.
- Left the password rules in `security.inc.php` while the rest of the validation was in `register.inc.php`.
- Left `declare(strict_types=1)` in all files, also a footer without code, and `bindValue()` with types. More complicated than necessary.
- Moved the CSRF check to `db.inc.php` and removed `db.inc.php` from header. The pages got hidden dependencies.
- Silently deleted sessions in `db.inc.php` to hide the bug with the session keys.
- Named functions `validate...()` even though they returned an error list, so `if (validateEmail(...))` became true on error.
- Hid the `mysqldump` error in the log on a page only admin sees.
- Reported "no leftovers" after a search that skipped files in `.gitignore`. Read such files directly.
