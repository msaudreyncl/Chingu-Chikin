# Business workflows

## Online orders

1. Browse, configure each item and build a cart. Merge the guest cart by exact configuration at sign-in. Reprice and flag discontinued items before checkout.
2. Select pickup and payment. The server validates account, schedule, price, allocations, options, promotion and ingredient availability. In one transaction, create a Pending order with immutable line snapshots and hold any scheduled slot and limited promotion usage. Ingredient quantities are still available to other orders until confirmation.
3. For online GCash, submit the reference and proof with checkout. The order stays Pending and payment becomes Pending Verification. A cashier checks the actual transfer. A rejected payment may be resubmitted with a new reference while the order remains Pending, subject to the policy below. Cash and GCash at pickup start Unpaid.
4. Cashier confirmation revalidates the stored ingredient demand against current stock and creates ingredient reservations in the same transaction as the state change. For online GCash, confirmation requires Paid. A failed stock check leaves the order Pending for cashier action. A cancelled paid order enters an outstanding refund queue.
5. Kitchen starts preparation and consumes the held ingredients, then marks the order ready. The cashier verifies the order number against the pickup details, records collection if required and releases the Paid order. Each successful change writes history and relevant in-website notifications.

## Walk-in orders

1. Cashier creates a POS cart with the same menu, pricing, recipe and promo rules. A customer name identifies the order. Walk-ins enter the ASAP queue.
2. Validate stock and tender or GCash collection. In one transaction, create the order, record payment if collected, reserve stock and record Pending → Confirmed. Failed validation rolls back the sale. Cash change equals tender minus the order total and tender must cover the total. Pickup collection can occur before release.
3. The kitchen and release steps are shared with online orders. Paid orders can produce a print receipt and eligible walk-in transactions remain searchable by authorized staff.

## Order transitions

| From → To | Authorized actor | Guards and effects |
|---|---|---|
| New → Pending | Customer or cashier | Valid checkout, unique submission token and order number. |
| Pending → Confirmed | Cashier or administrator | Reserve all ingredients atomically. Online GCash must be Paid. Assign cashier and record confirmation time. |
| Pending → Cancelled | Owning customer, cashier or administrator | Preserve reason where applicable. Release slot and promotion hold, handle any paid balance. |
| Confirmed → Preparing | Kitchen staff or administrator | Consume reserved balances in one transaction and record actual costs. |
| Preparing → Ready for Pickup | Kitchen staff or administrator | Record ready time and notify cashier and customer. |
| Ready for Pickup → Completed | Cashier or administrator | Paid balance satisfies total, pickup verified, record releaser and completion. Finalize promotion use. |
| Ready for Pickup → Unclaimed | Cashier or administrator | Grace period elapsed, no release occurred. Record reason and prepared-food waste impact once. |
| Confirmed, Preparing or Ready for Pickup → Cancelled | Administrator | Document reason. Release reserved stock before preparation, record applicable prepared loss afterward and address payments. |

Completed, Cancelled and Unclaimed are terminal order states. Refund events can occur independently. Concurrent mutations lock the order row and validate its current state. Store each status event with previous/new state, actor, timestamp and reason. Proposed unclaimed eligibility starts at the later of ready time and scheduled pickup, or ready time for ASAP, plus 60 minutes.

## Payment transitions

| From → To | Actor | Guard and evidence |
|---|---|---|
| New → Unpaid | System | Cash or GCash at pickup. |
| New/Unpaid/Rejected → Pending Verification | Customer or authorized cashier | Open eligible order, private image and valid unused reference. Preserve previous attempts. |
| Pending Verification → Paid | Cashier or administrator | Verify actual amount and reference. Record actor, amount and time. |
| Pending Verification → Rejected | Cashier or administrator | Document reason and notify customer. |
| Unpaid → Paid | Cashier or administrator | Record cash tender/change or confirmed GCash at counter. A zero-total order records a zero-value settlement if zero-total promos are approved. |
| Paid → Refunded | Administrator | Record evidence of the externally completed full refund, amount, timestamp and reason. |

Payment record represents the current state. Attempts preserve review evidence and events preserve financial effects. Cancelling an unverified order ends its checkout. A later-discovered incoming transfer requires reconciliation before reimbursement. A recorded refund cannot authorize release. Partial refunds, if approved, use refund events with individual amounts and require an explicit balance and release policy.

## Inventory and costing

1. Normalize stock to grams, milliliters or pieces. Aggregate demand per ingredient from product and variant recipes, per-piece flavor allocations and selected add-ons, multiplied by order quantity. Freeze this demand at order placement. Propose a base recipe plus additive variant requirements. Use a zero-common base and full per-variant recipes when sizes require different quantities.
2. At confirmation, acquire the order lock and inventory-item locks in ascending ID order. Allocate eligible batch stock, proposed first-expiring-first-out (FEFO), then oldest received stock. Reserve only if every ingredient can be covered. Each reservation records the order, batch and quantity. Prevent negative or over-reserved balances. Batch availability equals physical quantity minus still-held reservations, with expired/unusable batches excluded from order eligibility.
3. At preparation, lock in the same order. Validate holds and batch eligibility again. Deduct the physical quantities, close the holds as consumed and write one consumption movement per hold with its locked-in batch cost. Commit the order status, stock and movements together. A duplicate request returns the recorded outcome or a conflict.
4. Pending cancellation has no ingredient hold. Confirmed cancellation releases holds with no physical delta. Post-preparation cancellation or unclaimed status records prepared-food impact using the original consumption costs and no physical movement. Raw waste reduces available batch stock only with a negative movement. If a held batch expires or becomes unusable, block preparation until authorized staff reallocate or cancel the affected orders.
5. Post stock delivery receipt, receipt lines, new batches and positive movements in one transaction. Snapshot conversion factors and received cost. Propose actual allocated batch costing for consumption and raw losses. Report physical, reserved, eligible available, expired and low-stock quantities separately.

## Decisions for approval

| ID | Decision needed | Proposed default or required input |
|---|---|---|
| D01 | Pickup operating calendar and limits | Provide weekly hours, closures, preparation lead time, slot interval and capacity. Count pending reservations toward scheduled capacity. Use three Manila calendar days ahead inclusive of the third future day. Decide whether ASAP closes outside operating hours and whether to enforce separate ASAP capacity. |
| D02 | Pending expiry and slot release | Agree a Pending timeout, staff response window and whether a rejected payment extends the hold. Expire through an idempotent job. Route orders with unresolved incoming payments to cashier review. |
| D03 | Payment deadlines, retries and refunds | Approve manual verification before online GCash confirmation, new reference on resubmission and uniqueness across GCash collections. Supply store account details and upload limits. Decide whether rejected references may be corrected, whether cashiers can verify their own POS transactions, and whether partial refunds and paid unclaimed refunds are permitted. |
| D04 | Pickup and scheduling exceptions | Approve the later-of-ready-or-schedule grace anchor. Decide early pickup rules, how far ahead scheduled orders appear in the active KDS, and how staff document pickup verification or rescheduling. |
| D05 | Price and recipes | Approve per-piece or per-selected-flavor premium surcharges by flavor, base-plus-additive variant recipes and one option selection per value. Provide production product sizes, recipes and prices. Decide whether already submitted customer orders require approval after catalog edits or use frozen demand and prices as proposed. |
| D06 | Batch management | Approve FEFO allocation, actual batch costing, Manila expiry cutoff, shelf-life eligibility at scheduled prep and supervisor reallocation. Confirm who may post inventory adjustments and when write-offs apply. |
| D07 | Promotions | Agree promo hold/release policy, treatment of paid cancellations and unclaimed orders for usage, qualifying subtotal including extras and rounding rules including zero-total orders. Proposed quota counts held plus redeemed orders. |
| D08 | Receipts and reports | Confirm receipt issuance point and business address. Proposed sales basis is completed orders on completion date net of refunds recognized on refund date, with separate collection and unclaimed payment reports. Approve Monday-start weeks and discount allocation to lines for category performance. |
| D09 | Roles and data retention | Confirm admin overrides, cashier record visibility, staff role combinations, retention for private proofs/account data, account deactivation policy, and any audit retention requirements. |
| D10 | Notifications and waste | Agree expiry warning thresholds, staff recipients, alert scheduling and stock alert deduplication. Approve one prepared-waste impact record per fully written-off order and define whether partial prepared waste is needed. |
