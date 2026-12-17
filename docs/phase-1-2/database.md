# Proposed database architecture and data dictionary

Use one `chingu_chikin_db` InnoDB database with utf8mb4, strict SQL mode and explicit transactions. The model is in third normal form for operational reference data. Order and receipt snapshots deliberately preserve facts as sold. Cart options and flavors stay relational. A cart reserves neither stock nor a promo quota.

## Reading the dictionary

Fields marked `?` are nullable. Other fields are required. `id` is an auto-generated unsigned BIGINT primary key. `FK(table)` is an unsigned BIGINT foreign key. `PK(...)` specifies a composite primary key and `UQ(...)` specifies a unique constraint. `money` is DECIMAL(14,2), `qty` is DECIMAL(16,4), `cost` is DECIMAL(18,8), `factor` is DECIMAL(18,8), `pct` is DECIMAL(5,2), `int` is unsigned INT, `bool` is a boolean, `ts` is UTC DATETIME(6), `date` and `time` are Manila business calendar types. `v(n)` is VARCHAR(n), `text` is TEXT, `json` is validated JSON and `code` is an application allowlisted VARCHAR(40). `audit` expands to created_at and updated_at, both ts. Name and amount snapshots are explicit. Suggested lengths and database versions will be validated against the selected XAMPP release before migrations.

## Identity

| Table | Columns | Key rules and meaning |
|---|---|---|
| users | id, first_name v(80), last_name v(80), email v(254), mobile v(30), password_hash v(255), active bool, audit | UQ(email), canonical email, deactivation preserves history. |
| roles | id, code code, title v(80) | UQ(code), seeded customer, cashier, kitchen, administrator. |
| user_roles | user_id FK(users), role_id FK(roles), assigned_by? FK(users), assigned_at ts | PK(user_id, role_id). |
| auth_rate_buckets | bucket_key v(64), failures int, window_start ts, blocked_until? ts | PK(bucket_key), keyed hash of rate-limit identity, expiry indexed for cleanup. |
| mutation_requests | id, actor_id FK(users), operation code, token v(64), request_hash v(64), response_code int, response json, created_at ts | UQ(actor_id, operation, token). Persist successful outcomes with the mutation. Same key and different request is a conflict. Allowlisted non-sensitive response data only. |

## Catalog and cart

| Table | Columns | Key rules and meaning |
|---|---|---|
| categories | id, name v(120), slug v(120), display_order int, active bool, audit | UQ(slug). |
| products | id, category_id FK(categories), sku v(64), name v(150), description text, image_path? v(255), base_price money, base_pieces? int, min_flavors int, max_flavors int, featured bool, enabled bool, display_order int, archived_at? ts, audit | UQ(sku). Zero flavor maximum indicates no flavor selection. |
| product_variants | id, product_id FK(products), sku v(64), name v(120), pieces? int, price_delta money, active bool, display_order int, audit | UQ(sku), UQ(product_id, id). Variant ownership is checked at checkout. |
| flavors | id, name v(100), description text, image_path? v(255), surcharge money, surcharge_basis code, enabled bool, archived_at? ts, audit | UQ(name). Basis per_piece or per_selection. |
| product_flavors | product_id FK(products), flavor_id FK(flavors) | PK(product_id, flavor_id). |
| option_groups | id, name v(100), selection_mode code, min_choices int, max_choices int, active bool, audit | Single selection caps at one. Required is derived from positive minimum. |
| option_values | id, group_id FK(option_groups), name v(120), surcharge money, enabled bool, is_default bool, display_order int, audit | UQ(group_id, name). Default selections must satisfy group limits. |
| product_option_groups | product_id FK(products), group_id FK(option_groups), display_order int | PK(product_id, group_id). |
| carts | id, user_id? FK(users), guest_key_hash? v(64), audit | UQ(user_id), UQ(guest_key_hash), exactly one owner. |
| cart_items | id, cart_id FK(carts), product_id FK(products), variant_id? FK(product_variants), quantity int, instructions? v(500), configuration_hash v(64), audit | UQ(cart_id, configuration_hash), canonical options, allocations and instructions form identity. |
| cart_item_flavors | cart_item_id FK(cart_items), flavor_id FK(flavors), pieces int | PK(cart_item_id, flavor_id). |
| cart_item_options | cart_item_id FK(cart_items), option_id FK(option_values) | PK(cart_item_id, option_id). |

## Pickup and orders

| Table | Columns | Key rules and meaning |
|---|---|---|
| store_settings | id, store_name v(150), tagline v(150), address text, logo_path? v(255), gcash_name? v(120), gcash_account? v(30), preparation_minutes int, slot_minutes int, slot_capacity int, schedule_days int, grace_minutes int, expiry_warning_days int, pending_timeout_minutes int, updated_by FK(users), audit | Singleton. Seed approval defaults, with max three days and 60-minute grace. |
| operating_hours | id, weekday int, opens_at time, closes_at time | UQ(weekday, opens_at), validate nonoverlap. Split overnight hours across calendar days if approved. |
| store_closures | id, starts_at ts, ends_at ts, reason v(255), created_by FK(users) | Index time range. Closure overrides normal hours. |
| pickup_slots | id, starts_at ts, capacity int, closed bool | UQ(starts_at), lock row for capacity. A slot’s occupied count is derived from its claims. |
| orders | id, order_number v(40), source code, customer_id? FK(users), cashier_id? FK(users), customer_name v(160), contact_mobile? v(30), pickup_type code, pickup_at? ts, instructions? v(500), status code, subtotal money, discount money, total money, created_at ts, updated_at ts, confirmed_at? ts, preparing_at? ts, ready_at? ts, completed_at? ts, unclaimed_eligible_at? ts, released_by? FK(users) | UQ(order_number). Online requires customer. Walk-in requires cashier. Scheduled requires pickup_at. total = subtotal − discount. |
| pickup_claims | id, slot_id FK(pickup_slots), order_id FK(orders), claimed_at ts, released_at? ts | UQ(order_id), scheduled orders only. Lock the slot before acquiring/releasing capacity. Retain completed occupancy for that service window. |
| order_items | id, order_id FK(orders), product_id FK(products), variant_id? FK(product_variants), sku_snapshot v(64), name_snapshot v(150), category_snapshot v(120), variant_snapshot? v(120), pieces_per_serving? int, quantity int, base_price money, variant_delta money, unit_price money, line_subtotal money, allocated_discount money, instructions? v(500) | Amounts are fixed at submission. Line discounts sum to the order discount. |
| order_item_flavors | id, order_item_id FK(order_items), flavor_id FK(flavors), name_snapshot v(100), pieces int, price_basis code, surcharge money, amount_per_serving money | UQ(order_item_id, flavor_id). |
| order_item_options | id, order_item_id FK(order_items), option_id FK(option_values), group_snapshot v(100), name_snapshot v(120), surcharge money | UQ(order_item_id, option_id). |
| order_ingredient_demands | order_id FK(orders), inventory_item_id FK(inventory_items), quantity qty | PK(order_id, inventory_item_id). Immutable normalized recipe requirements. |
| order_status_history | id, order_id FK(orders), prior_status? code, new_status code, actor_id? FK(users), reason? v(500), occurred_at ts | Initial prior state may be null. Null actor identifies a system event. |

## Payment, promotions and receipts

| Table | Columns | Key rules and meaning |
|---|---|---|
| payments | id, order_id FK(orders), method code, status code, amount_due money, audit | UQ(order_id), one collection arrangement per order. |
| payment_attempts | id, payment_id FK(payments), reference? v(64), status code, submitted_by FK(users), submitted_at ts, reviewed_by? FK(users), reviewed_at? ts, rejection_reason? v(500) | UQ(reference) on normalized GCash references across channels. Pickup cash has no GCash reference. |
| payment_proofs | id, attempt_id FK(payment_attempts), storage_key v(100), mime v(80), byte_size int, created_at ts, purged_at? ts | UQ(attempt_id), UQ(storage_key). Serve only through protected endpoint. Retain review evidence metadata after approved cleanup. |
| payment_events | id, payment_id FK(payments), attempt_id? FK(payment_attempts), prior_status? code, new_status code, event_type code, amount money, tendered? money, change_due? money, actor_id? FK(users), reason? v(500), external_reference? v(100), occurred_at ts | Append-only. Amount is zero for nonfinancial events. Collection and refund are identifiable event types with positive amounts. |
| promotions | id, code v(40), description text, discount_type code, fixed_amount? money, percentage? pct, minimum_subtotal money, maximum_discount? money, starts_at ts, ends_at ts, total_limit? int, active bool, audit | UQ(code), canonical uppercase. Exactly one discount value appropriate to type. |
| promotion_channels | promotion_id FK(promotions), source code | PK(promotion_id, source). |
| promotion_redemptions | id, promotion_id FK(promotions), order_id FK(orders), code_snapshot v(40), discount money, state code, held_at ts, redeemed_at? ts, released_at? ts | UQ(order_id). Quota checks lock promotion row. |
| receipts | id, order_id FK(orders), receipt_number v(40), issued_at ts, snapshot json | UQ(order_id), UQ(receipt_number). Frozen presentation snapshot of store, order lines, cashier and payment at issue. Display later refunds through payment history. |

## Inventory and recipes

| Table | Columns | Key rules and meaning |
|---|---|---|
| units_of_measure | id, code v(20), dimension code, to_base_factor factor | UQ(code). Seed g/kg, ml/L and pc. Conversions stay within dimension. |
| inventory_categories | id, name v(100), active bool | UQ(name). |
| inventory_items | id, category_id FK(inventory_categories), base_unit_id FK(units_of_measure), sku v(64), name v(120), reorder_level qty, active bool, audit | UQ(sku). Base-unit factor equals one. Current quantities and weighted on-hand display cost derive from batch balances. |
| suppliers | id, name v(150), contact_name? v(150), phone? v(30), email? v(254), address? text, active bool, audit | Index name. Purchase history follows posted receipts. |
| supplier_items | supplier_id FK(suppliers), inventory_item_id FK(inventory_items), supplier_sku? v(64) | PK(supplier_id, inventory_item_id). |
| stock_receipts | id, number v(40), supplier_id FK(suppliers), supplier_reference? v(100), delivered_on date, posted_by FK(users), posted_at ts, total_cost money | UQ(number). Posted records are immutable. Check duplicate supplier documents during receipt posting. |
| stock_receipt_items | id, receipt_id FK(stock_receipts), inventory_item_id FK(inventory_items), received_unit_id FK(units_of_measure), received_quantity qty, applied_factor factor, base_quantity qty, received_unit_cost cost, line_cost money | One line per lot when cost or expiry differs. |
| inventory_batches | id, inventory_item_id FK(inventory_items), receipt_item_id FK(stock_receipt_items), lot_code? v(100), expires_on? date, received_at ts, on_hand qty, base_unit_cost cost, usable bool | UQ(receipt_item_id). on_hand ≥ 0, active reservations derived from stock_reservations. Opening stock posts as a dated receipt. |
| product_recipes | product_id FK(products), inventory_item_id FK(inventory_items), quantity qty | PK(product_id, inventory_item_id). Quantity per sale unit. |
| variant_recipes | variant_id FK(product_variants), inventory_item_id FK(inventory_items), quantity qty | PK(variant_id, inventory_item_id). Additive per sale unit. |
| flavor_recipes | flavor_id FK(flavors), inventory_item_id FK(inventory_items), quantity qty | PK(flavor_id, inventory_item_id). Quantity per flavored piece. |
| option_recipes | option_id FK(option_values), inventory_item_id FK(inventory_items), quantity qty | PK(option_id, inventory_item_id). Quantity per selected option per sale unit. |
| stock_reservations | id, order_id FK(orders), batch_id FK(inventory_batches), quantity qty, status code, reserved_by FK(users), reserved_at ts, closed_at? ts | Positive quantity. Held, consumed or released. Historical holds stay queryable after reallocation. |
| waste_records | id, order_id? FK(orders), batch_id? FK(inventory_batches), quantity qty, unit_id FK(units_of_measure), reason code, estimated_cost money, occurred_at ts, recorded_by FK(users), notes? text | Exactly one source. UQ(order_id) for a prepared-order write-off. Prepared write-off uses pieces or sale units under approved policy. |
| stock_movements | id, batch_id FK(inventory_batches), reservation_id? FK(stock_reservations), receipt_item_id? FK(stock_receipt_items), waste_id? FK(waste_records), type code, delta qty, unit_cost cost, actor_id FK(users), occurred_at ts, reason? v(500) | UQ(reservation_id), UQ(receipt_item_id), UQ(waste_id). Receive positive, consume/raw waste negative. Admin corrections require reason and audit. |

## Notifications and audit

| Table | Columns | Key rules and meaning |
|---|---|---|
| notifications | id, user_id FK(users), order_id? FK(orders), inventory_item_id? FK(inventory_items), product_id? FK(products), event_type code, event_key v(120), title v(150), body text, created_at ts, read_at? ts | UQ(user_id, event_key). Stable event keys prevent repeat inserts from polling or retries. |
| activity_logs | id, actor_id? FK(users), action code, entity_type code, entity_key v(80), details json, occurred_at ts | Append-only. Entity references are audit identifiers to preserve history. Exclude credentials and payment images. |

## Integrity and access paths

- Restrict deletion for users, ingredients, catalog and other reference rows retained by history. Allow cascades on ephemeral cart children, with cart cleanup and merging isolated from order history. Composite ownership keys or transactional checks ensure matching product/variant, payment/attempt and receipt/batch. Check all positive quantities, valid flag/state combinations, discounts, date ranges and compatible dimensions at the service and database levels where supported.
- Index all foreign keys. Add order indexes on (source, status, created_at), (customer_id, created_at), (status, pickup_at), (status, unclaimed_eligible_at) and (status, completed_at). Index payment events by type/time and histories by parent/time/id. Index notification inbox by user/read time/created time.
- Index batches by item/usable/expiry/received time and holds by batch/status and order/status. Index movements by batch/time and type/time, scheduled claims by slot/released time, receipts by supplier/date, and promo usage by promotion/state. Use catalog indexes on active/category/display order. Review query plans against seeded scale before adding further indexes.
- Serialize ingredient mutations on the item row in stable order and lock affected batches. Use one lock order across services covering order, payment, slot, promotion, inventory items and batches. Use atomic checks and current locking reads for contested quotas and stock. Retry transient deadlocks with a bounded backoff. Preserve request identity across retries.
- Reconcile on-hand balances with movement deltas and active reservations with frozen ingredient demand. Report sales and collections independently. Derive COGS from consumption movements linked to reservations. Expose prepared losses separately so they do not produce a second stock event. Protect exports from spreadsheet formula injection.
