# Chingu Chikin — System Plan
**"Every Chikin, Better with Chingu!"**

A web-based Korean Fried Chicken Ordering and Pickup Management System built with PHP, MySQL, HTML, CSS, JavaScript, Bootstrap 5, and XAMPP.

---

## Top-Level Overview

### Goal
Build a fully functional, pickup-only restaurant ordering system that demonstrates core DBMS concepts — relational schema design, normalization to 3NF, CRUD operations, SQL joins, aggregate functions, database transactions, referential integrity, and secure password handling — through a real-world web application.

### Scope
- Pickup-only orders; no delivery, no rider tracking.
- Cash on Pickup payment only; no online payment gateway.
- No real-time inventory deduction.
- Three authenticated user roles: Customer, Staff/Cashier, Admin.
- Promo codes supporting flat-amount and percentage-based discounts.
- Server-side image uploads for products (required) and categories (optional).
- Order cancellation with recorded reason, timestamp, and responsible user.
- Scheduled and ASAP pickup time selection within operating hours.
- Per-user and global promo code usage limits tracked via a normalized table.
- Historical preservation of all cancelled transactions for reporting.

### Out of Scope (v1)
- Delivery services and rider management
- Online payment gateway integration
- Real-time inventory tracking
- Mobile app

### Technology Stack
| Layer | Technology |
|---|---|
| Backend | PHP (vanilla, lightweight MVC-style) |
| Database | MySQL (via XAMPP / phpMyAdmin) |
| Frontend | HTML5, Bootstrap 5 (CDN), custom CSS overrides, Vanilla JavaScript |
| Server | Apache (XAMPP) |
| Auth / Sessions | PHP Sessions |
| DB Access | PHP PDO with prepared statements |

### Design Direction
Clean modern food app look: white/light background, red (`#d32f2f`) and gold (`#f9a825`) brand colors, high-quality food card images, minimal design. Bootstrap 5 for responsive layout. Custom CSS for brand-specific styling and overrides.

---

## System Actors and Roles

| Role | Access Level | Key Capabilities |
|---|---|---|
| **Guest** | Public | Browse menu only |
| **Customer** | Authenticated | Browse, cart, checkout, order history, cancel Pending orders, order status lookup |
| **Staff / Cashier** | Authenticated | View order queue, advance/cancel orders, confirm cash collected |
| **Admin** | Authenticated | Full CRUD on menu, users, promo codes; all order management; sales reports |

---

## Operational Workflows

### Customer Ordering Workflow
1. Guest visits the site → browses menu by category (public, no login required).
2. Guest attempts to add to cart → redirected to login/register.
3. Logged-in Customer selects a product → chooses variant (serving size / piece count) → picks flavors and allocates pieces per flavor (up to max_flavors for that variant; flavor picker hidden when max_flavors = 0) → adds to cart.
4. Customer reviews cart → applies one optional promo code → proceeds to checkout.
5. Customer enters pickup details: name, contact number, pickup type (ASAP or Scheduled). If Scheduled, selects a date (up to 3 days ahead) and a 30-minute time slot (Mon–Sun, 10:00 AM–9:00 PM). Both frontend and backend validate that the time is not in the past and is within operating hours.
6. System creates order record inside a database transaction (orders + order_items + order_item_flavors + payments + promo_code_uses).
7. Customer receives an on-screen order reference number (format: CC-YYYYMMDD-NNNN).
8. Customer can cancel the order while status is Pending from their order history dashboard, providing a cancellation reason. Cancellation releases the promo redemption.
9. Customer tracks order status via their dashboard or the public status lookup page (order reference + registered name).

### Order Status Lifecycle
```
Pending → Preparing → Ready for Pickup → Completed
    ↓           ↓              ↓
Cancelled   Cancelled      [cannot cancel]
```
- **Customer** may cancel: Pending only.
- **Staff/Admin** may cancel: Pending or Preparing only.
- **Completed** orders cannot be cancelled.
- All cancellations record: reason, cancelled_by (user_id), cancelled_at timestamp.
- Cancelled orders remain in the database for historical reporting.

### Staff Order Fulfillment Workflow
1. Staff logs in → sees today's active order queue (Pending / Preparing).
2. Staff marks an order **Preparing** when kitchen starts it.
3. Staff marks an order **Ready for Pickup** when it is boxed.
4. Customer arrives, pays cash → Staff marks order **Completed**, confirms cash collected (updates payments.status to 'paid', sets paid_at and collected_by).
5. Staff may cancel a Pending or Preparing order with a recorded reason.

### Admin Management Workflow
- Full CRUD: Categories, Products, Product Variants, Flavors, Product-Flavor mappings.
- User management: view all users, change roles, suspend/reactivate accounts.
- Promo code management: create/edit/deactivate codes (flat or percentage, global max_uses, per_user_limit, validity dates).
- Order oversight: view all orders across all statuses, filter by date/status, update any order status, cancel Pending/Preparing orders with recorded reason.
- Sales reports: daily/weekly revenue, completed order counts, bestselling products, popular flavors, payment breakdowns, promo usage — driven by SQL aggregate queries with date-range filtering.

---

## Database Schema

### Entity Overview

| Table | Purpose |
|---|---|
| `users` | All system users across all roles |
| `categories` | Menu categories (e.g. Boneless Chikin, Beverages) |
| `products` | Individual menu items within a category |
| `product_variants` | Serving size variants with base price and max flavors |
| `flavors` | Master list of all available flavors |
| `product_flavors` | Junction: compatible flavors per product |
| `orders` | Order header: customer, status, pickup details, promo, cancellation info |
| `order_items` | Line items: variant ordered, quantity, price snapshot |
| `order_item_flavors` | Normalized flavor allocations per order item |
| `payments` | Payment record per order (Cash on Pickup) |
| `promo_codes` | Promotional codes with discount type, global and per-user limits |
| `promo_code_uses` | Normalized per-user promo redemption tracking |

### Key Schema Decisions

**`users`**
- `user_id` PK AUTO_INCREMENT
- `name` VARCHAR NOT NULL
- `email` VARCHAR UNIQUE NOT NULL
- `password_hash` VARCHAR NOT NULL
- `phone` VARCHAR
- `role` ENUM('customer','staff','admin') DEFAULT 'customer'
- `is_active` BOOLEAN DEFAULT TRUE
- `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP

**`categories`**
- `category_id` PK AUTO_INCREMENT
- `name` VARCHAR NOT NULL
- `description` TEXT
- `image_path` VARCHAR NULL (optional; falls back to placeholder)
- `display_order` INT DEFAULT 0
- `is_active` BOOLEAN DEFAULT TRUE

**`products`**
- `product_id` PK AUTO_INCREMENT
- `category_id` FK → categories
- `name` VARCHAR NOT NULL
- `description` TEXT
- `image_path` VARCHAR NOT NULL (required; fallback to placeholder if missing)
- `is_available` BOOLEAN DEFAULT TRUE
- `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP

**`product_variants`**
- `variant_id` PK AUTO_INCREMENT
- `product_id` FK → products
- `label` VARCHAR NOT NULL (e.g. "6 pcs", "Regular", "Large", "1 pc")
- `piece_count` INT DEFAULT 0 (0 for non-piece-count products like Beverages)
- `base_price` DECIMAL(10,2) NOT NULL
- `max_flavors` INT DEFAULT 0 (0 = no flavor picker shown)
- `is_available` BOOLEAN DEFAULT TRUE

**`flavors`**
- `flavor_id` PK AUTO_INCREMENT
- `name` VARCHAR NOT NULL (e.g. "Soy Garlic", "Yangnyeom", "Snow Cheese")
- `is_premium` BOOLEAN DEFAULT FALSE
- `surcharge_amount` DECIMAL(10,2) DEFAULT 0.00
- `is_active` BOOLEAN DEFAULT TRUE

**`product_flavors`** (junction, composite PK)
- `product_id` FK → products
- `flavor_id` FK → flavors
- PRIMARY KEY (product_id, flavor_id)

**`orders`**
- `order_id` PK AUTO_INCREMENT
- `user_id` FK → users
- `order_reference` VARCHAR UNIQUE NOT NULL (format: CC-YYYYMMDD-NNNN)
- `status` ENUM('pending','preparing','ready','completed','cancelled') DEFAULT 'pending'
- `pickup_name` VARCHAR NOT NULL
- `pickup_contact` VARCHAR NOT NULL
- `pickup_type` ENUM('asap','scheduled') DEFAULT 'asap'
- `preferred_pickup_time` DATETIME NULL (NULL when asap)
- `promo_code_id` FK → promo_codes NULL
- `discount_amount` DECIMAL(10,2) DEFAULT 0.00
- `subtotal` DECIMAL(10,2) NOT NULL
- `total_amount` DECIMAL(10,2) NOT NULL
- `notes` TEXT NULL
- `cancelled_by` FK → users NULL
- `cancelled_at` TIMESTAMP NULL
- `cancellation_reason` TEXT NULL
- `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
- `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP

**`order_items`**
- `order_item_id` PK AUTO_INCREMENT
- `order_id` FK → orders
- `variant_id` FK → product_variants
- `quantity` INT NOT NULL
- `unit_price` DECIMAL(10,2) NOT NULL (snapshot at order time)
- `flavor_surcharge` DECIMAL(10,2) DEFAULT 0.00 (total surcharge for all flavors on this item)
- `line_total` DECIMAL(10,2) NOT NULL

**`order_item_flavors`**
- `order_item_flavor_id` PK AUTO_INCREMENT
- `order_item_id` FK → order_items
- `flavor_id` FK → flavors
- `pieces_allocated` INT NOT NULL
- `surcharge_per_piece` DECIMAL(10,2) DEFAULT 0.00 (snapshot at order time)
- `line_surcharge` DECIMAL(10,2) NOT NULL
- Validation rule: SUM(pieces_allocated) per order_item = variant.piece_count × item.quantity
- Validation rule: COUNT(DISTINCT flavor_id) per order_item ≤ variant.max_flavors

**`payments`**
- `payment_id` PK AUTO_INCREMENT
- `order_id` FK → orders UNIQUE
- `method` ENUM('cash_on_pickup') DEFAULT 'cash_on_pickup'
- `status` ENUM('pending','paid','cancelled') DEFAULT 'pending'
- `amount_due` DECIMAL(10,2) NOT NULL
- `amount_paid` DECIMAL(10,2) NULL
- `paid_at` TIMESTAMP NULL
- `collected_by` FK → users NULL

**`promo_codes`**
- `promo_code_id` PK AUTO_INCREMENT
- `code` VARCHAR UNIQUE NOT NULL
- `description` TEXT
- `discount_type` ENUM('flat','percentage') NOT NULL
- `discount_value` DECIMAL(10,2) NOT NULL
- `min_order_amount` DECIMAL(10,2) DEFAULT 0.00
- `max_uses` INT NULL (NULL = unlimited global uses)
- `per_user_limit` INT NULL (NULL = no per-user restriction; 1 = one-time use per user)
- `times_used` INT DEFAULT 0
- `valid_from` DATE NOT NULL
- `valid_until` DATE NOT NULL
- `is_active` BOOLEAN DEFAULT TRUE

**`promo_code_uses`** (normalized per-user redemption tracking)
- `use_id` PK AUTO_INCREMENT
- `promo_code_id` FK → promo_codes
- `user_id` FK → users
- `order_id` FK → orders
- `used_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
- INDEX on (promo_code_id, user_id) for per-user count queries
- Note: When an order is cancelled, its corresponding promo_code_uses row is deleted, releasing the redemption.

### Image Upload Rules
- Product images: required at upload time; server validates MIME type (JPEG/PNG/WebP), max 2MB; stored in `public/assets/images/products/`; filename sanitized and unique (e.g. `product_{id}_{timestamp}.jpg`).
- Category images: optional; same validation rules when provided; stored in `public/assets/images/categories/`; default placeholder used when absent.
- Only the file path is stored in the database — never BLOBs.

### Pickup Time Rules
- Operating hours: Monday–Sunday, 10:00 AM – 9:00 PM.
- Scheduled pickups: date selector limited to today + 3 calendar days; time slot dropdown in 30-minute increments within operating hours.
- ASAP: no time input required; order placed immediately.
- Validation on both frontend (JS disables past dates/slots) and backend (PHP rejects invalid times before INSERT).
- Last available slot: 8:30 PM (last 30-min slot that starts before 9:00 PM).

### Promo Code Redemption Rules
- Only one promo code per order transaction.
- At checkout: validate active status, validity dates, min_order_amount, global max_uses vs times_used, and per-user count vs per_user_limit.
- promo_codes.times_used is incremented inside the same transaction as order placement.
- A promo_code_uses row is inserted in the same transaction.
- On cancellation: promo_code_uses row is deleted and promo_codes.times_used is decremented in the same cancellation transaction.
- Cancelled orders retain the promo_code_id FK on the orders row for historical reporting, but the redemption is released.

### Demonstrated DBMS Concepts Map

| Concept | Where Demonstrated |
|---|---|
| Primary Keys | All 12 tables |
| Foreign Keys | All relational links enumerated in schema above |
| Composite PK | `product_flavors` |
| ENUM constraints | `users.role`, `orders.status`, `orders.pickup_type`, `payments.method`, `payments.status`, `promo_codes.discount_type` |
| UNIQUE constraints | `users.email`, `orders.order_reference`, `promo_codes.code`, `payments.order_id` |
| NOT NULL constraints | All required fields throughout |
| DEFAULT values | Timestamps, booleans, enum defaults |
| SQL JOINs | Order detail, menu display, reports, promo usage queries |
| Aggregate Functions | Sales reports: SUM, COUNT, AVG, GROUP BY, ORDER BY, HAVING |
| Date-based filtering | Reports: WHERE orders.created_at BETWEEN date range |
| Transactions | Order placement, order cancellation (each atomic across multiple tables) |
| Password Hashing | password_hash() / password_verify() — registration and login |
| Referential integrity | FK constraints prevent orphan records; soft-delete patterns for historical data |
| Business rule validation | Flavor allocation, pickup time, promo eligibility — PHP layer before INSERT |
| Historical data preservation | Cancelled orders and their items remain; promo_code_uses deleted but order FK retained |
| Normalization (3NF) | No transitive dependencies; price/surcharge snapshots in order tables rather than recalculated |

---

## Project Architecture

### Folder Structure

```
Chingu-Chikin/
├── index.php                        # Front controller / router
├── .htaccess                        # Clean URL rewrite rules
├── config/
│   └── database.php                 # PDO singleton, exception mode
├── controllers/
│   ├── AuthController.php
│   ├── MenuController.php
│   ├── CartController.php
│   ├── OrderController.php
│   ├── AdminController.php
│   └── StaffController.php
├── models/
│   ├── User.php
│   ├── Category.php
│   ├── Product.php
│   ├── ProductVariant.php
│   ├── Flavor.php
│   ├── Order.php
│   ├── OrderItem.php
│   ├── Payment.php
│   ├── PromoCode.php
│   └── PromoCodeUse.php
├── views/
│   ├── layouts/
│   │   ├── header.php
│   │   └── footer.php
│   ├── auth/
│   │   ├── login.php
│   │   └── register.php
│   ├── menu/
│   │   ├── index.php
│   │   └── product.php
│   ├── cart/
│   │   └── index.php
│   ├── checkout/
│   │   └── index.php
│   ├── orders/
│   │   ├── confirmation.php
│   │   ├── history.php
│   │   ├── detail.php
│   │   └── track.php
│   ├── admin/
│   │   ├── dashboard.php
│   │   ├── categories/
│   │   │   ├── index.php
│   │   │   ├── create.php
│   │   │   └── edit.php
│   │   ├── products/
│   │   │   ├── index.php
│   │   │   ├── create.php
│   │   │   └── edit.php
│   │   ├── flavors/
│   │   │   ├── index.php
│   │   │   ├── create.php
│   │   │   └── edit.php
│   │   ├── orders/
│   │   │   ├── index.php
│   │   │   └── detail.php
│   │   ├── users/
│   │   │   └── index.php
│   │   ├── promos/
│   │   │   ├── index.php
│   │   │   ├── create.php
│   │   │   └── edit.php
│   │   └── reports/
│   │       └── index.php
│   └── staff/
│       ├── queue.php
│       └── order_detail.php
├── middleware/
│   └── Auth.php                     # requireRole(), isLoggedIn()
├── helpers/
│   ├── session.php                  # Flash messages, session helpers
│   ├── validation.php               # Input validation helpers
│   ├── upload.php                   # Image upload and validation
│   └── format.php                   # Currency, date, string formatting
├── public/
│   └── assets/
│       ├── css/
│       │   ├── main.css             # Global brand overrides on Bootstrap
│       │   ├── menu.css
│       │   ├── cart.css
│       │   ├── admin.css
│       │   └── staff.css
│       ├── js/
│       │   ├── cart.js
│       │   ├── flavor-picker.js
│       │   ├── pickup-time.js       # Pickup time slot validation (JS)
│       │   └── admin.js             # Admin charts (Canvas API)
│       └── images/
│           ├── products/            # Uploaded product images
│           ├── categories/          # Uploaded category images
│           └── placeholder.jpg      # Default product placeholder
└── database/
    ├── schema.sql                   # All CREATE TABLE statements
    └── seeds.sql                    # Realistic test data
```

### Routing Convention
All HTTP requests pass through `index.php`. Clean URLs via `.htaccess` rewrite to `?page=controller/action`. The router maps page tokens to controller classes and methods.

Example: `GET /menu` → `MenuController::index()` | `POST /cart/add` → `CartController::add()`

### Session-Based Cart
Cart stored in `$_SESSION['cart']` as an array keyed by a unique cart key (variant_id + flavor allocation hash). Each entry holds: variant_id, quantity, unit_price, max_flavors, flavor allocations (array of flavor_id → pieces_allocated + surcharge_per_piece). Cleared on successful order placement.

### Database Access Pattern
All DB access uses PHP PDO with prepared statements. No string interpolation in SQL. Single PDO instance from `config/database.php`. Transactions use `beginTransaction()` / `commit()` / `rollBack()` explicitly.

---

## UI/UX Direction

### Visual Identity
- **Background:** Clean white / light gray (`#ffffff`, `#f8f9fa`)
- **Primary Brand Color:** Red (`#d32f2f`) — CTAs, navbar, badges
- **Secondary Brand Color:** Gold (`#f9a825`) — prices, highlights, star ratings
- **Text:** Dark charcoal (`#212529`) primary; muted gray (`#6c757d`) secondary
- **Cards:** White with soft shadow (`box-shadow: 0 2px 8px rgba(0,0,0,0.1)`)
- **Typography:** Google Fonts — "Noto Sans KR" for brand headings (Korean identity); Inter or system-ui for body text
- **Framework:** Bootstrap 5 (CDN) for grid, components, and utilities; custom CSS for brand colors and overrides

### Key Pages and UI Patterns

| Page | Key UI Elements |
|---|---|
| Home / Menu | Sticky category filter nav, Bootstrap card grid (4→2→1 col), product image, name, base price, "Order Now" button |
| Product Detail | Variant selector (radio/button group), conditional flavor picker with piece allocator, running price display, quantity input |
| Cart | Bootstrap table of line items, expandable flavor summary per item, promo code input with live validation, order total breakdown |
| Checkout | Two-column form: pickup details left, order summary right; ASAP/Scheduled toggle; date+time slot picker |
| Order Confirmation | Reference number highlight, order summary, link to track status |
| Order Tracking | Public lookup form (reference + name), Bootstrap progress steps bar for order status |
| Customer Dashboard | Orders table with colored status badges, cancel button on Pending rows, link to full detail |
| Staff Queue | Tabbed view by status (Pending / Preparing / Ready), order cards with action buttons, cash confirmation modal |
| Admin Dashboard | Bootstrap summary cards (orders today, revenue, pending), sidebar nav |
| Admin Tables | Responsive Bootstrap tables with inline action buttons, confirmation modals for destructive actions |
| Admin Reports | Date-range filter, summary stat cards, Bootstrap table for top products, Canvas API bar charts |

### Bootstrap 5 Usage Policy
- Use Bootstrap for layout (grid, flexbox utilities), navigation (navbar), modals, alerts, badges, tables, forms, and buttons.
- Override brand colors via custom CSS variables and class overrides — do not modify Bootstrap source.
- All pages must be responsive out of the box from Bootstrap's grid.

---

## Phased Development Plan

---

### Phase 1 — Foundation and Database Setup
**Status:** `[x] done`

**Intent:** Establish the project skeleton, complete database schema (12 tables), and seeded test data so all subsequent phases have a stable, consistent foundation.

**Expected Outcomes:**
- Full folder structure exists as defined in the Architecture section.
- MySQL database `chingu_chikin` created with all 12 tables, all FK constraints, indexes, and InnoDB engine.
- Seed data: 1 admin, 1 staff, 3 customers; all 9 categories; 20+ products covering all category types; variants for each product (including max_flavors=0 for non-chicken); all 6 standard flavors + 2 premium flavors; product-flavor mappings; 3 promo codes with varied rules; sample promo_code_uses rows.
- `config/database.php` PDO singleton functional with exception error mode.
- `index.php` front controller with basic routing skeleton.
- `.htaccess` clean URL rewriting configured.
- `middleware/Auth.php` with `requireRole()` and `isLoggedIn()` guards.

**Todo List:**
1. Create the full folder structure as defined in the Architecture section.
2. Write `database/schema.sql` — all 12 CREATE TABLE statements with FK constraints, indexes, ENUMs, DEFAULTs.
3. Write `database/seeds.sql` — realistic test data covering all tables and edge cases.
4. Implement `config/database.php` (PDO singleton, exception mode, charset utf8mb4).
5. Implement `index.php` front controller with page-based routing dispatch.
6. Configure `.htaccess` for clean URL rewrites to index.php.
7. Implement `middleware/Auth.php` with `requireRole($role)` and `isLoggedIn()`.

**Relevant Context:** Schema fully defined in the Database Schema section. Use ENGINE=InnoDB for all tables. All seed passwords use `password_hash('password', PASSWORD_DEFAULT)`. Include `public/assets/images/placeholder.jpg`.

---

### Phase 2 — Authentication System
**Status:** `[x] done`

**Intent:** Implement secure user registration, login, logout, and role-based session management. All protected routes depend on this phase being complete.

**Expected Outcomes:**
- Register page: validates email uniqueness, hashes password with PASSWORD_DEFAULT, inserts user with role='customer'.
- Login page: looks up by email, verifies with `password_verify()`, sets session variables (user_id, role, name, email).
- Logout: destroys session cleanly, redirects to home/menu.
- Auth middleware redirects unauthenticated users to login; redirects wrong-role users to their appropriate home.
- Flash message system (setFlash / getFlash) works across redirects.
- Bootstrap-styled auth pages with brand color applied.

**Todo List:**
1. Implement `models/User.php` — `findByEmail()`, `create()`, `findById()`.
2. Implement `controllers/AuthController.php` — `showLogin()`, `login()`, `showRegister()`, `register()`, `logout()`.
3. Build `views/auth/login.php` and `views/auth/register.php` with Bootstrap form layout and inline validation feedback.
4. Implement `helpers/session.php` — `setFlash()`, `getFlash()`, `isLoggedIn()`, `currentUser()`, `requireRole()`.
5. Apply `requireRole()` guards to all non-public routes in the router.
6. Write `public/assets/css/main.css` with brand color variables and Bootstrap overrides.

---

### Phase 3 — Public Menu and Product Display
**Status:** `[ ] pending`

**Intent:** Build the public-facing menu so guests and customers can browse all products by category, see product details, and understand available variants and flavors before logging in.

**Expected Outcomes:**
- Menu page shows sticky category filter nav and Bootstrap product card grid (image, name, base price, "Order Now" button).
- Product detail page shows all variants with prices, and lists compatible flavors (or hides flavor section when max_flavors = 0).
- Menu is fully browsable without login; "Order Now" redirects to login if unauthenticated.
- Pages use Bootstrap 5 grid + custom brand CSS; product images fall back to placeholder.

**Todo List:**
1. Implement `models/Category.php` — `getAll()`, `getActive()`.
2. Implement `models/Product.php` — `getAllByCategory()`, `findById()` (with variants and flavors via JOIN).
3. Implement `models/ProductVariant.php` — `getByProductId()`.
4. Implement `models/Flavor.php` — `getByProductId()`.
5. Implement `controllers/MenuController.php` — `index()` with optional category filter, `product()` for detail page.
6. Build `views/menu/index.php` — category nav tabs, Bootstrap card grid.
7. Build `views/menu/product.php` — variant selector, flavor info panel (hidden when max_flavors = 0).
8. Build `views/layouts/header.php` and `views/layouts/footer.php` with Bootstrap navbar including cart count badge placeholder.
9. Write `public/assets/css/menu.css`.

---

### Phase 4 — Cart and Flavor Picker
**Status:** `[ ] pending`

**Intent:** Implement the session-based cart with the flavor allocation picker. This is the most JavaScript-intensive phase and enforces the core product variant + flavor business rules.

**Expected Outcomes:**
- Logged-in customer selects a variant → flavor picker appears if max_flavors > 0 and product has compatible flavors.
- Flavor picker enforces: total allocated pieces = variant.piece_count × quantity; distinct flavors selected ≤ max_flavors.
- Premium flavor surcharges shown per flavor and reflected in running item price.
- "Add to Cart" (POST) stores item in session cart with full flavor allocation.
- Cart page: Bootstrap table of line items, collapsible flavor allocation detail per item, promo code input field.
- Quantity updates (+ / − buttons) and item removal work via POST.
- Promo code validation: active, within validity dates, min order amount met, global uses not exceeded, per-user limit not exceeded.
- Order total breakdown shows subtotal, discount, and final total.
- Cart count badge in header updates via AJAX.
- Non-chicken products (Beverages, Sides, Fries without flavor) add directly with no flavor picker.

**Todo List:**
1. Implement `controllers/CartController.php` — `add()`, `update()`, `remove()`, `view()`, `applyPromo()`, `removePromo()`.
2. Build `views/cart/index.php` with Bootstrap table, promo input, and totals breakdown.
3. Write `public/assets/js/flavor-picker.js` — vanilla JS: show/hide flavor picker, piece allocation inputs, surcharge running total, validation messages.
4. Write `public/assets/js/pickup-time.js` stub (used in Phase 5 checkout; placeholder here).
5. Implement `models/PromoCode.php` — `findByCode()`, `validateForUser()`, `incrementUses()`, `decrementUses()`.
6. Implement `models/PromoCodeUse.php` — `create()`, `countByUser()`, `deleteByOrderId()`.
7. Write `public/assets/css/cart.css`.
8. Add AJAX endpoint `cart/count` returning cart item count for the header badge.

---

### Phase 5 — Checkout, Order Placement, and Pickup Time
**Status:** `[ ] pending`

**Intent:** Implement the checkout form with pickup time selection, and the atomic database transaction that creates the order. This is the primary DBMS demonstration — an atomic multi-table insert with rollback on failure.

**Expected Outcomes:**
- Checkout page: order summary + pickup detail form with ASAP / Scheduled toggle.
- Scheduled pickup: date picker (today + up to 3 days) and 30-min time slot dropdown (10:00 AM – 8:30 PM); JS disables past slots; PHP validates on submit.
- On submit, PHP wraps inserts into orders, order_items, order_item_flavors, payments, and promo_code_uses in a single PDO transaction; rolls back entirely on any failure.
- Order reference generated: CC-YYYYMMDD-NNNN (sequential within the day, padded to 4 digits).
- promo_codes.times_used incremented within the same transaction.
- Session cart cleared on successful commit.
- Customer redirected to order confirmation page with reference number and summary.
- Both frontend JS and backend PHP validate pickup time rules.

**Todo List:**
1. Implement `controllers/OrderController.php` — `showCheckout()`, `placeOrder()`, `confirmation()`.
2. Implement `models/Order.php` — `create()` (full transaction logic), `generateReference()`, `findById()`.
3. Implement `models/OrderItem.php` — `createBulk()`.
4. Implement `models/Payment.php` — `create()`, `updateStatus()`.
5. Write transactional order placement in `Order::create()`: beginTransaction → insert orders → insert order_items → insert order_item_flavors → insert payments → insert promo_code_uses → increment promo times_used → commit (rollback on exception).
6. Build `views/checkout/index.php` with Bootstrap two-column layout: left = form, right = order summary.
7. Build `views/orders/confirmation.php` with order reference number displayed prominently.
8. Write `public/assets/js/pickup-time.js` — populate date selector (3-day window), populate 30-min time slots, disable slots before current time for today, enforce 10 AM–8:30 PM range.
9. Add backend pickup time validation in `helpers/validation.php`.

---

### Phase 6 — Order Cancellation
**Status:** `[ ] pending`

**Intent:** Implement the cancellation workflow for customers (Pending only) and staff/admin (Pending or Preparing). Record reason, timestamp, and responsible user. Release promo redemptions atomically. Preserve cancelled orders for historical reporting.

**Expected Outcomes:**
- Customer dashboard shows "Cancel Order" button on Pending orders; clicking opens a reason input modal.
- Cancellation POST: PHP checks eligibility (status = pending for customer), then runs cancellation transaction: UPDATE orders SET status = 'cancelled', cancelled_by, cancelled_at, cancellation_reason; UPDATE payments SET status = 'cancelled'; DELETE promo_code_uses WHERE order_id; DECREMENT promo_codes.times_used. All in one transaction.
- Staff and admin can cancel Pending or Preparing orders from their respective dashboards.
- Cancelled orders remain visible in all order lists with 'cancelled' status badge.
- Completed orders have no cancel button — backend rejects cancellation attempts on completed orders regardless.

**Todo List:**
1. Add `cancel()` method to `models/Order.php` with the full cancellation transaction.
2. Add `cancelOrder()` action to `controllers/OrderController.php` (customer-facing).
3. Add `cancelOrder()` actions to `controllers/StaffController.php` and `controllers/AdminController.php`.
4. Update `views/orders/history.php` and `views/orders/detail.php` to show cancel button conditionally.
5. Add cancellation reason modal (Bootstrap modal with textarea) in customer-facing views.
6. Add cancellation UI to staff and admin order views.
7. Add backend validation: check order ownership (customer), check role permissions, check status is not 'completed' or already 'cancelled'.

---

### Phase 7 — Customer Order History and Status Tracking
**Status:** `[ ] pending`

**Intent:** Give customers visibility into their full order history and allow public order status lookup using reference number, demonstrating multi-table SQL JOINs.

**Expected Outcomes:**
- Customer dashboard: all past orders with date, reference, total, and colored status badge; cancel button on Pending rows.
- Order detail page: full breakdown — items, variant labels, flavor allocations with piece counts, surcharges, payment status.
- Public tracking page: form accepts order reference + registered name; returns current status with Bootstrap progress steps indicator.
- Order detail SQL query joins: orders → order_items → product_variants → products → order_item_flavors → flavors.

**Todo List:**
1. Add `history()`, `detail()`, `track()` to `controllers/OrderController.php`.
2. Build `views/orders/history.php` — Bootstrap table with status badges and cancel buttons.
3. Build `views/orders/detail.php` — full order breakdown with flavor allocations per item.
4. Build `views/orders/track.php` — public lookup form + Bootstrap progress steps bar driven by JS.
5. Write `Order::findDetailById()` with the multi-table JOIN query.
6. Write `Order::findByReferenceAndName()` for the public tracking lookup.

---

### Phase 8 — Staff Dashboard
**Status:** `[ ] pending`

**Intent:** Give staff the live order queue to manage fulfillment status and confirm cash collection, demonstrating role-based access control and UPDATE operations.

**Expected Outcomes:**
- Staff-only routes; `requireRole('staff')` middleware blocks other roles.
- Order queue shows today's orders grouped by status (Pending / Preparing / Ready) in tabs.
- Staff can advance status (Pending → Preparing → Ready → Completed) with one-click POST action.
- On Completed: modal to confirm cash collected → updates payments.status = 'paid', paid_at = NOW(), collected_by = staff user_id.
- Staff can cancel Pending or Preparing orders with a reason via modal.
- Order detail view shows full item + flavor breakdown for the counter.

**Todo List:**
1. Implement `controllers/StaffController.php` — `queue()`, `updateStatus()`, `confirmPayment()`.
2. Build `views/staff/queue.php` — tabbed Bootstrap layout by order status, action buttons per order.
3. Build `views/staff/order_detail.php` — full item and flavor detail for reference at the counter.
4. Add Bootstrap confirmation modals for status advances and cancellations.
5. Write `public/assets/css/staff.css`.
6. Apply `requireRole('staff')` to all staff routes in the router.

---

### Phase 9 — Admin Dashboard: Menu Management
**Status:** `[ ] pending`

**Intent:** Implement the full CRUD admin interface for all menu entities. This is the most CRUD-intensive phase and demonstrates create/read/update/delete across relational data with image uploads.

**Expected Outcomes:**
- Admin CRUD: Categories (name, description, optional image, display order, active toggle).
- Admin CRUD: Products (name, description, category assignment, required image upload, available toggle).
- Admin CRUD: Product Variants (label, piece_count, base_price, max_flavors, available toggle) — linked to parent product.
- Admin CRUD: Flavors master list (name, is_premium, surcharge_amount, active toggle).
- Admin management: Product-Flavor mappings — assign/unassign flavors from a product's detail page.
- Image uploads: validate MIME type (JPEG/PNG/WebP), max 2MB, store to `/public/assets/images/products/` or `/categories/`, save path to DB.
- Delete operations: check for FK references; soft-delete (set is_active = FALSE) preferred over hard-delete for products/variants to preserve order history integrity.

**Todo List:**
1. Implement full CRUD actions for Categories, Products, Variants, Flavors in `controllers/AdminController.php`.
2. Add `update()`, `softDelete()`, `hardDelete()` methods to all menu models.
3. Build all admin views under `views/admin/categories/`, `products/`, `flavors/`.
4. Implement `helpers/upload.php` — `handleImageUpload()` with MIME validation, size check, unique filename generation, and directory storage.
5. Write `public/assets/css/admin.css`.
6. Apply `requireRole('admin')` to all admin routes.

---

### Phase 10 — Admin Dashboard: User, Promo, and Order Management
**Status:** `[ ] pending`

**Intent:** Complete the admin panel with user management, promo code CRUD, and full order oversight including cancellation capability.

**Expected Outcomes:**
- Admin can view all users, change their role (customer/staff/admin), and toggle account active status.
- Admin CRUD for promo codes: code, discount type, discount value, min order, max_uses, per_user_limit, validity dates, active toggle.
- Promo usage report per code: times_used count, list of redemptions from promo_code_uses JOIN users JOIN orders.
- Admin order list: all orders across all statuses, filterable by date range and status; link to full detail.
- Admin can manually update any order status and cancel Pending/Preparing orders with recorded reason.

**Todo List:**
1. Add `listUsers()`, `updateRole()`, `toggleUserActive()` to `controllers/AdminController.php`.
2. Add full promo code CRUD actions to `controllers/AdminController.php`.
3. Add order management actions: `listOrders()` with filters, `updateOrderStatus()`, `cancelOrder()`.
4. Build views: `views/admin/users/index.php`, `views/admin/promos/` (index, create, edit), `views/admin/orders/` (index, detail).
5. Write promo usage query in `models/PromoCode.php` using JOIN on promo_code_uses, users, orders.

---

### Phase 11 — Admin Sales Reports
**Status:** `[ ] pending`

**Intent:** Implement the reporting module demonstrating SQL aggregate functions over relational order data. All data from live database queries, not hardcoded values.

**Expected Outcomes:**
- Summary cards: total orders today, total revenue today, completed order count, average order value — all from SQL aggregates.
- Date-range filter applies WHERE orders.created_at BETWEEN on all report queries.
- Top 10 bestselling products: JOIN order_items → product_variants → products, GROUP BY product, ORDER BY SUM(quantity) DESC.
- Popular flavors: JOIN order_item_flavors → flavors, GROUP BY flavor, ORDER BY SUM(pieces_allocated) DESC.
- Revenue by category: JOIN to categories, GROUP BY category, SUM(line_total).
- Promo code usage summary: redemption count, total discount amount per code.
- Payment method breakdown (currently only cash_on_pickup, but query structured for extensibility).
- Weekly trend: revenue GROUP BY date for the past 7 days (for bar chart).
- Charts: Canvas API bar charts for Top Products and Weekly Revenue using data from PHP JSON output.

**Todo List:**
1. Add report actions to `controllers/AdminController.php`: `reportsIndex()`, `getSummary()`, `getTopProducts()`, `getPopularFlavors()`, `getCategoryRevenue()`, `getPromoUsage()`, `getWeeklyTrend()`.
2. Write all report queries in `models/Order.php` and `models/PromoCode.php` using aggregate functions.
3. Build `views/admin/reports/index.php` — date-range filter form, Bootstrap stat cards, data tables, canvas chart containers.
4. Write `public/assets/js/admin.js` — Canvas API bar chart functions fed by JSON data embedded in the page.

---

### Phase 12 — Polish, Validation, and Security Hardening
**Status:** In progress. Routing, CSRF coverage, upload handling, error pages, setup documentation, and form validation were updated. Full responsive verification and per-form inline feedback coverage remain open.

**Intent:** Cross-cut security review, complete input validation coverage, error handling, and final UI polish before the system is demo-ready.

**Expected Outcomes:**
- All forms have server-side validation with descriptive inline error messages (Bootstrap's `.is-invalid` pattern).
- All DB queries use PDO prepared statements — zero raw string interpolation in SQL.
- CSRF protection tokens on all state-changing POST forms.
- XSS prevention: all output passed through `htmlspecialchars()` systematically.
- Role-based middleware covers every protected route — no unguarded endpoint.
- Image upload path traversal prevention in `helpers/upload.php`.
- 404 and generic error pages styled with Bootstrap + brand theme.
- Final responsive pass: test all pages at mobile, tablet, desktop widths.
- README.md: XAMPP setup instructions, database import steps, default login credentials for all three roles.

**Todo List:**
1. Audit all POST forms — add CSRF token generation and verification helper in `helpers/session.php`.
2. Audit all view files — apply `htmlspecialchars()` to every user-controlled output.
3. Audit `helpers/upload.php` — verify file path sanitization, reject non-image MIME types, enforce size cap.
4. Verify all routes in `index.php` router have the correct `requireRole()` guard applied.
5. Create styled `views/errors/404.php` and `views/errors/500.php`.
6. Final responsive CSS pass on all public-facing and admin pages.
7. Write `README.md` with XAMPP/MySQL setup, schema import steps, seed data steps, and default credentials table.

---

## DBMS Concepts Demonstration Checklist

| DBMS Concept | Phase | Specific Location |
|---|---|---|
| Table creation with PK/FK | 1 | `database/schema.sql` — all 12 tables |
| Composite primary key | 1 | `product_flavors(product_id, flavor_id)` |
| ENUM domain constraints | 1 | `users.role`, `orders.status`, `orders.pickup_type`, `payments.status`, `promo_codes.discount_type` |
| UNIQUE constraints | 1 | `users.email`, `orders.order_reference`, `promo_codes.code`, `payments.order_id` |
| NOT NULL + DEFAULT values | 1 | Throughout schema — data integrity without application defaults |
| INSERT (Create) | 2, 5 | Registration, order placement transaction |
| SELECT (Read) | 3, 7 | Menu display with JOINs, order history |
| UPDATE (Update) | 6, 8, 10 | Order status, payment confirmation, user management |
| DELETE (soft/hard) | 9, 10 | Menu items (soft-delete), promo redemption release |
| Multi-table JOIN | 7, 11 | Order detail across 6 tables, sales report aggregations |
| Aggregate functions | 11 | SUM, COUNT, AVG, GROUP BY, ORDER BY, HAVING in reports |
| Date-range filtering | 11 | WHERE orders.created_at BETWEEN in all report queries |
| Database transactions | 5, 6 | Order placement and order cancellation — both atomic multi-table |
| Secure password hashing | 2 | `password_hash()` / `password_verify()` — registration and login |
| Referential integrity | Throughout | FK constraints; soft-delete preserves history; promo release via DELETE+DECREMENT in transaction |
| Business rule validation | 4, 5 | Flavor allocation, pickup time enforcement — PHP layer before INSERT |
| Historical data preservation | 6 | Cancelled orders/items remain; promo_code_uses deleted but FK on orders retained |
| Normalization (3NF) | 1 | No transitive dependencies; no repeating groups; snapshots used for price accuracy |
| Role-based access control | 2, 12 | `requireRole()` middleware on every protected route |
