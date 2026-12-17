# System requirements

## Scope and users

One restaurant uses a shared catalog, order lifecycle, payment records, promotion engine and ingredient inventory across four interfaces. Guests browse, customers order for pickup, cashiers run the POS and release orders, kitchen staff prepare orders, and administrators maintain operations. The first release excludes delivery, riders, dine-in reservations, payment gateways, native apps, multiple branches, payroll, attendance, email and SMS, full accounting, AI recommendations and marketplace integrations.

## Functional requirements and modules

| ID | Module | Requirements |
|---|---|---|
| R01 | Accounts and access | Register with first and last name, unique email, mobile number, password and confirmation. Support login, logout and profile editing. Staff provisioning and role assignment require an administrator. Enforce authorization at each server endpoint and restrict customers to their own resources. |
| R02 | Storefront | Provide home, menu, About Us, account, cart, checkout, confirmation, tracking, history, digital receipt and notifications. Home shows promotions, featured products, best sellers from completed sales, brand and pickup details. Menu supports search, category filters, availability and a circular plus button. |
| R03 | Catalog | Manage categories, SKU, descriptions, photos, prices, variants, applicable flavors and option groups, recipes, display order, featured flags and manual availability. Archive historical catalog items. Seed Boneless Chikin, Chikin Wings, Classic Chikin, Chikin Rice Meals, Chingu Bundles, Fries and Loaded Fries, Korean Street Bites, Sides and Add-ons, and Beverages. “All” is a filter. Seed Original Crispy, Soy Garlic, Yangnyeom, Snow Cheese, Korean Buffalo, Salted Egg, Honey Butter, BBQ, Sweet Chili and Gochujang. Seed actual offerings from the brief with configurable recipes and individual prices generally from ₱79 to ₱199. |
| R04 | Customization and cart | Configure sizes, flavor splits, rice and upgrades, drinks, sides, extra chicken/rice/sauce, other add-ons and instructions. Groups support single or multiple choices, required and optional ranges, defaults, surcharges and recipes. Equal splits require divisible servings. Custom splits must sum to the selected piece count. Distinct configurations stay separate. Edit, remove and change quantities with itemized totals. Preserve a guest cart through navigation and sign-in. |
| R05 | Checkout and scheduling | Require an account for online checkout. Offer ASAP and scheduled pickup up to three days ahead. Enforce operating hours, closures, lead time and slot availability. Show customer and order details, pickup, instructions, payment method and totals. Recalculate all amounts and check eligibility before submission. |
| R06 | POS | Use a split-screen catalog and cart with search, categories, quick add, customization, quantities, a customer name, promo code and payment controls. Calculate change, confirm walk-in orders, show online order and payment queues, manage pickups and print receipts. |
| R07 | Orders and kitchen | Maintain one order record and auditable lifecycle per transaction. Show incoming, preparing, ready, scheduled and history views in a polling KDS. Cards display elapsed time, source, customer name, schedule, quantities, options, flavor allocations and instructions. Detect eligible unclaimed orders after 60 minutes, notify staff and record waste impact. |
| R08 | Payments | Support cash at pickup, GCash at pickup and online GCash. Show configured GCash details. Upload private payment proof with a unique reference. Cashiers verify actual funds before approval or record rejection. Track payment status and history independently, including refunds and cash tender/change. |
| R09 | Stock and recipes | Manage categories, item codes, base units, reorder levels, unit cost, batches and optional expiry. Calculate available stock from physical and reserved stock. Compute total ingredient requirements and recipe-derived availability for products, flavors and options. Reserve at confirmation, consume once at preparation, release held quantities on pre-preparation cancellation. |
| R10 | Suppliers and loss | Manage contacts and supplied items. Post deliveries with supplier references, quantity and unit, costs, batch/expiry and responsible staff. Record spoilage, expiry, accidental losses and unclaimed or cancelled prepared meals. Audit every stock movement and avoid duplicate deductions. |
| R11 | Promotions | Validate one code per transaction for fixed/percentage discount, minimum, maximum, dates, activity, channel and shared usage limit. Track redemptions. Clamp discount to the subtotal. |
| R12 | Receipts | Provide digital and 58/80 mm print views with store identity, order and customer details, date, source, item/option/flavor breakdown, discount, total, payment status, amounts tendered/change, cashier and thank-you message. Preserve historical names and prices. |
| R13 | Notifications | Provide unread counts and read/unread controls. Customers receive submission, verification/rejection, confirmation, preparing, ready, cancellation and completion. Cashiers receive new order/proof, ready and unclaimed eligibility. Administrators receive low/out-of-stock, unavailable products and expiry alerts. |
| R14 | Dashboard and reports | Calculate today/week/month sales, order counts by status, average order value, low/out-of-stock counts, best sellers and flavor popularity. Chart sales trends, channels, categories, product performance, payment mix, stock movements and waste. Provide daily, weekly, monthly and custom sales, product/flavor performance, orders/transactions, collections, inventory/low stock/movements, supplier purchases, waste, promotion usage and estimated gross profit. Support filters, sorting, search, pagination, printing and CSV. Include discounts and refunds and use captured ingredient costs for gross profit. |
| R15 | Administration | Manage catalog and recipes, orders and exceptions, payments, suppliers, receiving, waste, promotions, customers, staff, settings and activity logs. Record attributable reasons for exceptional changes. |

## Permissions

Each cell describes the permitted scope. The server denies operations outside it.

| Capability | Guest | Customer | Cashier | Kitchen staff | Administrator |
|---|---|---|---|---|---|
| Browse active menu, configure a cart | Yes | Yes | Yes | Public view | Yes |
| Register and manage personal profile | Register | Own | Own staff profile | Own staff profile | Own plus account administration |
| Submit orders | — | Online, own account | Walk-in | — | Walk-in and operational oversight |
| Read orders | — | Own | Operational queues and authorized records | Preparation projection | All |
| Cancel pending order | — | Own | Operational reason required | — | Yes |
| Confirm or reject incoming order | — | — | Yes | — | Yes |
| View proof and verify/collect payments | — | Submit own proof and see its outcome | Yes | — | Yes |
| Start preparation and mark ready | — | — | Read status | Yes | Authorized oversight |
| Complete paid pickup / mark unclaimed | — | — | Yes | — | Yes |
| Document exceptions and authorize refund | — | — | — | — | Yes |
| View or print receipts | — | Own | Authorized transactions | — | All |
| Read and manage notifications | — | Own | Own | Own if assigned | Own |
| Edit catalog, recipes, stock and suppliers | — | — | — | — | Yes |
| Edit promotions and store settings | — | — | — | — | Yes |
| Manage staff and customer accounts | — | — | — | — | Yes |
| Financial reports and activity logs | — | — | Operational records only | — | Yes |

## Quality and operating requirements

- **Platform.** PHP 8.x, OOP, MVC-inspired monolith, PDO prepared statements, PHP sessions, Composer, MySQL/MariaDB with InnoDB and utf8mb4 on XAMPP/Apache. HTML5, CSS3, Bootstrap 5, vanilla JS and Fetch, Bootstrap Icons, SweetAlert2, Chart.js, DataTables, Poppins and Inter. Browser Print API and thermal CSS are required. Dompdf is optional.
- **Design.** Use red #D62828, yellow #FFB703, cream #FFF8EE, white and charcoal #242424. Use responsive food photography and product cards, keyboard-operable dialogs, labeled inputs, clear focus indicators and accessible loading, status and empty states. Keep the POS efficient on desktop and kitchen cards readable at a distance.
- **Security.** Hash and verify passwords using PHP APIs. Rate-limit authentication. Regenerate sessions on login and use HttpOnly, SameSite and HTTPS Secure cookies in production. Apply CSRF protection to mutations, contextual output escaping, endpoint authorization, backend validation and private upload access. Put only public assets and the front controller under Apache’s document root. Keep secrets in environment configuration. Validate proof size, MIME and image decoding and use random private storage names. Return safe errors and keep sensitive values out of logs and exports.
- **Integrity.** Enforce relational keys, decimal money and quantity fields, transaction isolation, atomic state/history writes, request deduplication and inventory locking. Preserve snapshots and movement history. Archive operational reference records. Test failure and retry behavior.
- **Operations.** Store event timestamps in UTC and display in Manila time. Document XAMPP, Apache, Composer, environment setup, database migration and seeding, local URLs, development accounts, roles, troubleshooting and verified limitations.

## Acceptance scenarios

| Area | Observable result |
|---|---|
| Identity | Register and log in successfully. Duplicate email and incorrect credentials fail safely. Anonymous checkout and cross-account order, receipt and proof access are denied. |
| Catalog and pricing | Place a customized order with equal and custom flavor allocations. Reject a mismatched total, an indivisible equal split, an invalid option and a tampered total. Retrieve the original receipt after editing the live catalog. |
| Pickup and promotion | Accept a valid slot and code. Reject a past or closed slot, a fourth-day slot, an expired code and an ineligible channel. Concurrent attempts for the final slot or promo use respect capacity. |
| Online payment | Submit a screenshot and reference. Review as cashier, reject with reason or approve after checking funds. Payment remains pending until review. Concurrent reuse of a reference fails. |
| POS | Create a walk-in under a customer name using the shared pricing engine. Collect cash, verify change and print an itemized receipt. Reject short tender and duplicate checkout. |
| Inventory | Confirmation reserves the expected ingredients. Two simultaneous confirmations competing for the last stock allow only one. Recipe availability changes with stock. Pre-preparation cancellation releases holds. Preparing twice creates one deduction. |
| Kitchen and release | Poll incoming orders, start preparation and mark ready without full-page reload. Kitchen cannot see financial fields. Release requires ready and paid. Show eligibility at the 60-minute boundary and record unclaimed impact once. |
| Operations and reporting | Post a stock delivery and raw waste, reconcile balances to movements, then verify sales, payments, refunds and estimated gross profit against fixture orders. Exercise CSV export and both receipt widths. |
