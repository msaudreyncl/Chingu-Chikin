<div align="center">
  <img src="public/assets/images/brand-mascots.png" alt="Chingu Chikin chicken mascots" width="200">
  <img src="public/assets/images/brand-wordmark.png" alt="Chingu Chikin wordmark" width="230">
</div>

# Chingu Chikin

**A Web-Based Korean Fried Chicken Ordering and Pickup Management System Using MySQL**

*Every Chikin, Better with Chingu!*

## Overview

Chingu Chikin is a database-driven restaurant ordering and pickup management system developed as a Database Management Systems (DBMS) project at the Polytechnic University of the Philippines. Customers can browse Korean fried chicken products, choose serving sizes and flavors, place pickup orders, and track preparation status. Administrators manage the menu, process orders, record cash payments, and review sales reports.

The application runs locally using XAMPP and is deployed online using Vercel with a hosted MySQL database.

**Online system:** [chingu-chikin.vercel.app](https://chingu-chikin.vercel.app/)

## User manual

The illustrated user manual contains step-by-step instructions for both user roles, system access, troubleshooting, and database verification.

| Format | User manual |
| --- | --- |
| PDF | [View or download the PDF](Chingu%20Chikin%20User%20Manual.pdf) |
| Word | [Download the editable Word document](Chingu%20Chikin%20User%20Manual.docx) |
| HTML | [Download the HTML manual](Chingu%20Chikin%20User%20Manual.html) and open it in a browser |

## System features

### Customer

- Create an account, sign in, sign out, and update profile information.
- Browse products by category and customize the size, flavor, and quantity.
- Add, update, and remove items in the shopping cart.
- Place an ASAP or scheduled pickup order using Cash on Pickup.
- View the order confirmation receipt, order history, and status tracker.
- Track an order publicly using the reference number and pickup name.
- Cancel an order while it is Pending.

### Administrator

- Review daily orders, revenue, the pickup queue, and top-selling products on the dashboard.
- Create, edit, and deactivate menu categories.
- Create, edit, and deactivate products and manage their variants.
- Permanently delete unused products after administrator password confirmation.
- Review incoming orders, update preparation status, record cash payments, and complete pickups.
- Cancel eligible unpaid orders and view date-filtered sales reports.

Products and variants referenced by existing orders are protected to preserve transaction records.

## Order workflow

| Status | Description |
| --- | --- |
| Pending | The order has been received and is waiting for preparation. |
| Preparing | The administrator is processing the order. |
| Ready | The customer can collect the order and pay in cash. |
| Completed | Cash payment has been recorded and pickup is complete. |
| Cancelled | An eligible order has been cancelled. |

The normal sequence is **Pending → Preparing → Ready → Completed**. Cash payment must be recorded before completion. Scheduled pickups are available in half-hour slots from 10:00 AM to 8:30 PM, up to three days in advance.

## Technology stack

| Component | Technology |
| --- | --- |
| User interface | HTML, CSS, JavaScript, Bootstrap |
| Server-side application | PHP and Apache |
| Relational database | MySQL using PDO |
| Local development | XAMPP and phpMyAdmin |
| Online application hosting | Vercel Container runtime |
| Hosted MySQL | Railway |
| Hosted PHP sessions and carts | Upstash Redis |
| Hosted image uploads | Cloudinary |

## Database structure

The system uses seven relational tables. Primary keys, foreign keys, unique constraints, and database transactions support data integrity and consistent order processing.

| Table | Purpose |
| --- | --- |
| `users` | User accounts, hashed passwords, contact details, and roles |
| `categories` | Menu categories and active status |
| `products` | Product descriptions, images, availability, and category relationships |
| `product_variants` | Serving size and flavor combinations, prices, and availability |
| `orders` | Order reference, customer, pickup details, totals, and status |
| `order_items` | Ordered variants, quantities, and recorded prices |
| `payments` | Cash on Pickup amounts, status, and collection details |

A customer may place multiple orders, and each order contains order items and one payment record. Products belong to categories and may offer multiple variants. Sales reports use SQL joins and aggregate functions to summarize completed orders.

The schema and catalog seed data are available in [database/schema.sql](database/schema.sql) and [database/seeds.sql](database/seeds.sql).

## Run locally with XAMPP

### Requirements

- XAMPP with Apache and MySQL or MariaDB.
- PHP 8.1 or later with PDO MySQL, mbstring, and fileinfo enabled.
- Apache mod_rewrite and .htaccess overrides enabled.
- A modern web browser.

### Installation

1. Place the repository in the XAMPP `htdocs/Chingu-Chikin` directory, or clone it while inside htdocs:

   ```bash
   git clone https://github.com/msaudreyncl/Chingu-Chikin.git
   ```

2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open phpMyAdmin and import `database/schema.sql` to create the `chingu_chikin_dbms` database.
4. Import `database/seeds.sql` once into the new database to load sample menu items and local demonstration accounts.
5. If the local MySQL connection differs from the defaults, configure the `DB_*` environment variables for Apache or review [config/database.php](config/database.php). Allow Apache to write to `public/assets/images` for local uploads.
6. Open [http://localhost/Chingu-Chikin/](http://localhost/Chingu-Chikin/), or [http://localhost:8080/Chingu-Chikin/](http://localhost:8080/Chingu-Chikin/) if Apache uses port 8080. Adjust `RewriteBase` in `.htaccess` if installed in another directory.

### Local demo accounts

| Role | Email | Password |
| --- | --- | --- |
| Customer | `jisoo@email.com` | `password` |
| Administrator | `admin@chinguchikin.com` | `password` |

These accounts belong to the local seed data. On the hosted system, customers register their own accounts, and administrators use the credentials configured during online database initialization.

## Online deployment

The repository includes [Dockerfile.vercel](Dockerfile.vercel) and [vercel.json](vercel.json) for deploying PHP and Apache to Vercel. Use Railway for MySQL, Upstash Redis for shared sessions, and Cloudinary for persistent uploaded images.

### Environment variables

Configure these variables in the intended Vercel deployment environment. Keep passwords, tokens, and API secrets in the environment settings.

| Variable | Value |
| --- | --- |
| `DB_HOST` | Railway public TCP hostname |
| `DB_PORT` | Railway assigned public TCP port |
| `DB_NAME` | Hosted database name, usually `railway` |
| `DB_USER` | Railway database username |
| `DB_PASSWORD` | Railway database password |
| `REDIS_URL` | Complete Upstash `rediss://` connection URL, without assignment prefix or quotes |
| `CLOUDINARY_CLOUD_NAME` | Cloudinary cloud name |
| `CLOUDINARY_API_KEY` | Cloudinary API key |
| `CLOUDINARY_API_SECRET` | Cloudinary API secret |

### Initialize and deploy

1. Provision an empty MySQL database in Railway and enable its public TCP connection.
2. Create a Redis database in Upstash and an image storage account in Cloudinary.
3. From PowerShell at the project root, initialize the hosted database. Replace the placeholder host and port with the actual Railway public connection values:

   ```powershell
   $env:DB_HOST = '<Railway public hostname>'
   $env:DB_PORT = '<Railway public port>'
   $env:DB_NAME = 'railway'
   $env:DB_USER = 'root'
   $env:DB_PASSWORD = [System.Net.NetworkCredential]::new('', (Read-Host 'Railway password' -AsSecureString)).Password
   $env:ADMIN_PASSWORD = [System.Net.NetworkCredential]::new('', (Read-Host 'New online admin password (12-72 bytes)' -AsSecureString)).Password
   & D:/xampp/php/php.exe scripts/initialize-cloud-db.php
   ```

   Replace the PHP executable path if XAMPP is installed elsewhere. If the password cannot be pasted into the hidden prompt, copy it from Railway and use `$env:DB_PASSWORD = (Get-Clipboard -Raw).Trim()`. Close the terminal after initialization to clear its temporary environment variables.

4. Push the repository to GitHub and import it into a Vercel project. Select the Container preset if offered, use default build settings, and add the environment variables above.
5. Deploy the project. Open its generated Vercel URL and verify registration, login, ordering, payment recording, and reports.

The initializer creates the seven tables, loads the menu catalog, and creates the administrator (default email `admin@chinguchikin.com`) with the password provided. It rejects databases that already contain records. Hosted MySQL connections require TLS encryption, with server identity verification disabled for Railway's default self-signed certificate in this thesis deployment. Redis and Cloudinary use normal TLS certificate verification.

## Database verification

Open the MySQL service in Railway, then select its **Database** tab to inspect the seven tables. For local development, use phpMyAdmin. A test order should have a corresponding customer record, order, order items linked to variants, and one payment record. Processing a pickup and confirming cash payment should update the order and payment statuses. Completed orders should appear in the administrator's sales totals.

## Project structure

```text
Chingu-Chikin/
├── config/          Database and hosted session configuration
├── controllers/     Customer and administrator request handling
├── database/        SQL schema and seed data
├── helpers/         Session, validation, formatting, and upload helpers
├── middleware/      Authentication and role authorization
├── models/          Database access and business operations
├── public/          Stylesheets, scripts, images, fonts, and icons
├── scripts/         Hosted database initializer
├── views/           Customer, admin, and error page interfaces
├── index.php        Application router
├── Dockerfile.vercel
└── vercel.json
```

## Scope and limitations

Chingu Chikin focuses on online food ordering, restaurant pickup, Cash on Pickup payment recording, and basic sales reporting. Delivery services, rider tracking, online payment gateways, and automated inventory deduction are outside the current scope.

## Developers

Polytechnic University of the Philippines — Bachelor of Science in Computer Engineering

- Ronejolene Veron T. Bungag
- Jimuel A. Castro
- Kiel Eidrienn S. Flores
- Arianne P. Sales
