# Admin module: run and defend

## Run (XAMPP)
1. Copy this folder into `htdocs`, start Apache and MySQL.
2. You already created the database. Import `db/setup.sql` only for a fresh start: it DELETES all existing data.
3. Open http://localhost/campus_lost_found/ and log in: `admin@aiub.edu` / `password`.

## Flow (MVC)
Browser -> controller (checks role, validates) -> model (SQL) -> controller includes view (HTML only).
`api/` files work like controllers but reply with JSON.

## Likely viva questions
- **RBAC?** Login stores the role in `$_SESSION`. Every protected page calls `requireAdmin()`, which also re-checks role and status in the database, so a deactivated admin loses access at once.
- **Session vs cookie?** The session is kept on the server (who is logged in). Cookies are kept in the browser (theme, remembered email). No password or role is stored in our own cookies.
- **Validation?** PHP validates on the server because HTML and JavaScript checks can be bypassed.
- **SQL injection / XSS / CSRF?** Prepared statements / `htmlspecialchars()` through `e()` / a random token checked on every admin POST.
- **Passwords?** `password_hash()` and `password_verify()`.
- **Where is AJAX and JSON, and why?** Status change (no page reload) and duplicate email check (instant feedback). Everything else is a normal form.
- **Why PDO, not mysqli as in class?** To stay compatible with the provided `Database.php`. Same idea: prepare, then execute.
- **Context menu?** JavaScript catches the `contextmenu` event on a row and builds a menu from that row's buttons.
