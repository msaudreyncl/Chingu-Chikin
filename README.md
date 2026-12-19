# Chingu Chikin

Chingu Chikin is a pickup ordering system for customers and administrators.

## Set up with XAMPP

1. Place the project in the XAMPP `htdocs/Chingu-Chikin` folder. Use PHP 8.1 or later with `pdo_mysql`, `mbstring`, and `fileinfo` enabled.
2. Start Apache and MySQL in the XAMPP Control Panel. Enable Apache's `mod_rewrite` and allow `.htaccess` overrides for `htdocs`.
3. In phpMyAdmin, import `database/schema.sql` first. It creates the `chingu_chikin_dbms` database and its tables. Then import `database/seeds.sql` once into that database for sample menu items and demo users.
4. Check `config/database.php` if your local database host, port, username, or password differs from the XAMPP defaults. Apache needs write access to `public/assets/images` for admin uploads.
5. Open `http://localhost/Chingu-Chikin/`. If you use a different folder or deploy at the document root, adjust `RewriteBase` in `.htaccess`.

## Demo accounts

| Role | Email | Password |
| --- | --- | --- |
| Customer | jisoo@email.com | password |
| Admin | admin@chinguchikin.com | password |

Use the seeded accounts for local testing.

The schema has seven tables for users, categories, products, product variants, orders, order items, and payments. Configure each offered size and flavor combination as a product variant. Administrators move orders through preparation and readiness, record cash on pickup, then mark the order completed.

This version uses chingu_chikin_dbms. An earlier installation's chingu_chikin database remains available separately with its original records. If Apache listens on port 8080, open http://localhost:8080/Chingu-Chikin/.

## Deploy to Vercel

The project uses Vercel's Container runtime with PHP and Apache. The container serves the application at the domain root. It uses the same seven MySQL tables as XAMPP, Redis for PHP sessions, and Cloudinary for new image uploads.

Configure these environment variables in Vercel for the deployment environments you intend to use. Use Railway's public TCP hostname and assigned port, and enter the complete TLS Redis URL without an assignment prefix or quotes.

| Variable | Value |
| --- | --- |
| `DB_HOST` | Railway public hostname |
| `DB_PORT` | Railway public port |
| `DB_NAME` | Hosted database name, usually `railway` |
| `DB_USER` | Railway database username |
| `DB_PASSWORD` | Railway database password |
| `REDIS_URL` | Upstash `rediss://` connection URL |
| `CLOUDINARY_CLOUD_NAME` | Cloudinary cloud name |
| `CLOUDINARY_API_KEY` | Cloudinary API key |
| `CLOUDINARY_API_SECRET` | Cloudinary API secret |

Initialize the empty hosted database before deploying. In a separate PowerShell terminal at the project root, enter the connection details and run the initialization script. It creates the schema, seeds the menu, and creates an administrator with a password you choose. Local demo accounts and order history are excluded from the hosted initialization.

```powershell
$env:DB_HOST = '<Railway public hostname>'
$env:DB_PORT = '<Railway public port>'
$env:DB_NAME = 'railway'
$env:DB_USER = 'root'
$env:DB_PASSWORD = [System.Net.NetworkCredential]::new('', (Read-Host 'Railway password' -AsSecureString)).Password
$env:ADMIN_PASSWORD = [System.Net.NetworkCredential]::new('', (Read-Host 'New online admin password (12-72 bytes)' -AsSecureString)).Password
& D:/xampp/php/php.exe scripts/initialize-cloud-db.php
```

Close the terminal after initialization to clear its temporary environment variables. The administrator email defaults to `admin@chinguchikin.com`. You can create a new customer through the registration page. The initializer rejects databases that already contain records.

For the public Railway connection, the application requires TLS encryption and accepts Railway's default self-signed MySQL certificate without checking server identity. Use this configuration for the thesis demonstration. Redis and Cloudinary connections use normal TLS certificate verification.

Push the deployment files to GitHub, import the repository into Vercel, select the Container preset (if offered), and deploy with default build settings. The container build is defined in `Dockerfile.vercel` and `vercel.json`.
