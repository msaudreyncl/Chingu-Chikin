# Implementation and verification plan

## Proposed folder structure

```text
Chingu-Chikin/
  app/
    Controllers/
    Models/
    Services/
    Middleware/
    Helpers/
    Views/
      layouts/
      components/
      auth/
      customer/
      cashier/
      kitchen/
      admin/
  config/
    app.php
    database.php
  database/
    migrations/
    seeds/
    schema.sql
  docs/
    phase-1-2/
  public/
    index.php
    .htaccess
    assets/
      css/
      js/
      images/
      fonts/
  routes/
    web.php
    api.php
  storage/
    uploads/
      payment-proofs/
    receipts/
    logs/
  tests/
  .env
  .env.example
  .gitignore
  composer.json
  README.md
```

Apache virtual host serves `public/` as its document root. Because XAMPP can also expose the parent `htdocs` directory through its default host, explicitly block access to the project root and private directories through every host, then verify both routes. Composer provides PSR-4 app autoloading. Controllers authorize requests, validate request shape and delegate to domain services. Models and query objects encapsulate PDO operations. Services own business transactions and are shared by storefront, POS, KDS and administration. Use JSON endpoints for cart, status updates, polling and staff interactions. Keep actual environment files, uploads, logs and generated receipts out of Git.

## Milestones and exit checks

| Phase | Work and dependencies | Exit checks |
|---|---|---|
| 1 · Requirements | Review role permissions, user journeys, feature scope and acceptance cases. Resolve decisions D01–D10 with the owner. | Approve scope and clarify the policies that affect pricing, stock, release and financial reporting. |
| 2 · Logical database | Review dictionary and ERD against workflows. Reconcile transaction boundaries, row locks, snapshots and historical references. | Approve the architecture and remaining design choices before SQL or code. |
| 3 · Initialization and physical database | Establish folders, Composer, environment handling, XAMPP vhost and configuration. Confirm installed PHP/DB versions. Write ordered migrations, a fresh schema and realistic idempotent development seeds for roles/accounts, menu, recipes, suppliers and batches. | Provision a blank database and run seeding. Verify InnoDB, charset, constraints, PHP connectivity and denial of private paths over both Apache access routes. |
| 4 · Foundation | Implement front controller, routing, error handling, session and CSRF middleware, role/resource checks, login/registration, private file service and audit infrastructure. | Check registration, authorization, ownership, session rotation, invalid CSRF, rate limiting and private uploads. |
| 5 · Catalog | Build catalog administration, variant and flavor applicability, option groups, photos, public reads and shared pricing validation. | Test option limits, equal/custom allocations, premium rules, archival and invalid input. |
| 6 · Inventory | Build units, ingredient demand projection, recipe editing, suppliers, receipt posting, locking, reservations, movements and stock-derived availability. | Verify base-unit conversions, per-batch costs, concurrent reservations, duplicate postings, spoilage and expired batch handling. |
| 7 · Storefront | Build responsive homepage, menu, account areas, product dialog, persistent cart and checkout UI using shared catalog services. | Verify mobile and desktop navigation, guest cart merge, distinct configurations, availability and accessible interaction. |
| 8 · Orders and payments | Implement pickup slots, checkout, promo holds, private GCash proof submission/review, cashier confirmation, tracking and cancellation. | Test valid and out-of-window pickup, duplicate submission, concurrent slot/promo quota, payment proof ownership, rejection and reference reuse, stock errors and cancellation. |
| 9 · POS | Build split-screen cashier catalog/cart, tender and change, GCash collection, confirmation and release controls. | Verify a walk-in transaction through the same pricing and inventory paths and reject short tender or unauthorized release. |
| 10 · Kitchen | Build KDS polling, ordering by service urgency, preparation and ready actions, and kitchen history. | Verify restricted payloads, stale updates, duplicate starts and exactly-once stock consumption. |
| 11 · Supporting modules | Complete promotion admin, web notifications, unclaimed eligibility, waste routes, receipts, refund actions and activity logs. | Verify 58 and 80 mm output, expired claims, refund history, once-only notification events and loss accounting. |
| 12 · Reporting | Implement report queries, filters, charts, DataTables and print/CSV, along with operational and financial dashboards. | Reconcile fixtures across completion dates, payment dates, refunds, ingredient costs and prepared losses. Verify exports, sorting, search and empty states. |
| 13 · Verification and deployment | Exercise all role journeys, rollback paths and concurrent writes. Verify accessibility, responsive layout, deployment protections, upgrade/backup documentation and local setup. | Document executed checks and residual limitations, reproduce installation from a clean XAMPP setup and complete end-to-end acceptance. |

For concurrency tests, use two independent database sessions against a seeded test database. Race reservations for the same last ingredients, the last promotion use and pickup slot, and two preparation requests for one order. Assert committed records, histories and balances after both requests finish. Include a forced failure mid-transaction and verify rollback. Test multiple business dates in Asia/Manila, including cutoff boundaries and refund dates that differ from sale completion dates.

Publish a phase summary with changed files, database changes, executed tests and outcomes, limitations, verification instructions and the next phase. Sample staff accounts and recipes belong in development seeders. Production setup creates an administrator with unique credentials through a controlled process.
