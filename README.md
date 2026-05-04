# Brog Blog Platform

Procedural PHP blog platform with session auth, encrypted emails, and role-based admin tools.

## Setup (XAMPP)

1. Copy this project into `htdocs/Brog`.
2. Start Apache and MySQL from XAMPP.
3. Import the schema at [database/schema.sql](database/schema.sql) using phpMyAdmin.
4. Update app settings in [config/Config.php](config/Config.php):
  - `APP_URL` to match your local URL (example: `http://localhost/Brog`).
  - `DB_HOST`, `DB_USER`, `DB_PASS`, and `DB_NAME` as needed.
  - `ENCRYPTION_KEY` to a secure 32-byte value.
5. Ensure the upload folder exists and is writable: `Asset/uploads`.

## Usage

- Home feed: `http://localhost/Brog/index.php`
- Login: `http://localhost/Brog/login.php`
- Register: `http://localhost/Brog/register.php`
- Create post (auth required): `http://localhost/Brog/user/create-post.php`
- Admin dashboard (ADMIN role): `http://localhost/Brog/Admin/dashboard.php`

## Admin user

Register a normal user first, then promote them to admin in the database:

```sql
UPDATE users SET role = 'ADMIN' WHERE id = 1;
```

## Notes

- Emails are encrypted at rest and decrypted when needed for display.
- Passwords are hashed with bcrypt (`password_hash`).
- File uploads are stored in `Asset/uploads`.
