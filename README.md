# Chingu Chikin

Chingu Chikin is a pickup ordering system for customers, store staff, and administrators.

## Set up with XAMPP

1. Place the project in the XAMPP `htdocs/Chingu-Chikin` folder. Use PHP 8.1 or later with `pdo_mysql`, `mbstring`, and `fileinfo` enabled.
2. Start Apache and MySQL in the XAMPP Control Panel. Enable Apache's `mod_rewrite` and allow `.htaccess` overrides for `htdocs`.
3. In phpMyAdmin, import `database/schema.sql` first. It creates the `chingu_chikin` database and its tables. Then import `database/seeds.sql` once into that database for sample menu items and demo users.
4. Check `config/database.php` if your local database host, port, username, or password differs from the XAMPP defaults. Apache needs write access to `public/assets/images` for admin uploads.
5. Open `http://localhost/Chingu-Chikin/`. If you use a different folder or deploy at the document root, adjust `RewriteBase` in `.htaccess`.

## Demo accounts

| Role | Email | Password |
| --- | --- | --- |
| Customer | jisoo@email.com | password |
| Staff | staff@chinguchikin.com | password |
| Admin | admin@chinguchikin.com | password |

Use the seeded accounts for local testing.
