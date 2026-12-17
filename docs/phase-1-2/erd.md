# Entity relationship diagram

Each diagram shows relationships owned by its tables. A referenced table may appear in more than one diagram. Foreign-key roles are labeled by column. Each parent can have zero or more child rows unless the child foreign key is unique. Composite keys and conditional rules are in the [data dictionary](database.md).

## Identity

```mermaid
erDiagram
    users
    roles
    users ||--o{ user_roles : user_id
    roles ||--o{ user_roles : role_id
    users |o--o{ user_roles : assigned_by
    auth_rate_buckets
    users ||--o{ mutation_requests : actor_id
```

## Catalog and cart

```mermaid
erDiagram
    categories
    categories ||--o{ products : category_id
    products ||--o{ product_variants : product_id
    flavors
    products ||--o{ product_flavors : product_id
    flavors ||--o{ product_flavors : flavor_id
    option_groups
    option_groups ||--o{ option_values : group_id
    products ||--o{ product_option_groups : product_id
    option_groups ||--o{ product_option_groups : group_id
    users |o--o| carts : user_id
    carts ||--o{ cart_items : cart_id
    products ||--o{ cart_items : product_id
    product_variants |o--o{ cart_items : variant_id
    cart_items ||--o{ cart_item_flavors : cart_item_id
    flavors ||--o{ cart_item_flavors : flavor_id
    cart_items ||--o{ cart_item_options : cart_item_id
    option_values ||--o{ cart_item_options : option_id
```

## Pickup and orders

```mermaid
erDiagram
    users ||--o{ store_settings : updated_by
    operating_hours
    users ||--o{ store_closures : created_by
    pickup_slots
    users |o--o{ orders : customer_id
    users |o--o{ orders : cashier_id
    users |o--o{ orders : released_by
    pickup_slots ||--o{ pickup_claims : slot_id
    orders ||--o| pickup_claims : order_id
    orders ||--o{ order_items : order_id
    products ||--o{ order_items : product_id
    product_variants |o--o{ order_items : variant_id
    order_items ||--o{ order_item_flavors : order_item_id
    flavors ||--o{ order_item_flavors : flavor_id
    order_items ||--o{ order_item_options : order_item_id
    option_values ||--o{ order_item_options : option_id
    orders ||--o{ order_ingredient_demands : order_id
    inventory_items ||--o{ order_ingredient_demands : inventory_item_id
    orders ||--o{ order_status_history : order_id
    users |o--o{ order_status_history : actor_id
```

## Payment, promotions and receipts

```mermaid
erDiagram
    orders ||--o| payments : order_id
    payments ||--o{ payment_attempts : payment_id
    users ||--o{ payment_attempts : submitted_by
    users |o--o{ payment_attempts : reviewed_by
    payment_attempts ||--o| payment_proofs : attempt_id
    payments ||--o{ payment_events : payment_id
    payment_attempts |o--o{ payment_events : attempt_id
    users |o--o{ payment_events : actor_id
    promotions
    promotions ||--o{ promotion_channels : promotion_id
    promotions ||--o{ promotion_redemptions : promotion_id
    orders ||--o| promotion_redemptions : order_id
    orders ||--o| receipts : order_id
```

## Inventory and recipes

```mermaid
erDiagram
    units_of_measure
    inventory_categories
    inventory_categories ||--o{ inventory_items : category_id
    units_of_measure ||--o{ inventory_items : base_unit_id
    suppliers
    suppliers ||--o{ supplier_items : supplier_id
    inventory_items ||--o{ supplier_items : inventory_item_id
    suppliers ||--o{ stock_receipts : supplier_id
    users ||--o{ stock_receipts : posted_by
    stock_receipts ||--o{ stock_receipt_items : receipt_id
    inventory_items ||--o{ stock_receipt_items : inventory_item_id
    units_of_measure ||--o{ stock_receipt_items : received_unit_id
    inventory_items ||--o{ inventory_batches : inventory_item_id
    stock_receipt_items ||--o| inventory_batches : receipt_item_id
    products ||--o{ product_recipes : product_id
    inventory_items ||--o{ product_recipes : inventory_item_id
    product_variants ||--o{ variant_recipes : variant_id
    inventory_items ||--o{ variant_recipes : inventory_item_id
    flavors ||--o{ flavor_recipes : flavor_id
    inventory_items ||--o{ flavor_recipes : inventory_item_id
    option_values ||--o{ option_recipes : option_id
    inventory_items ||--o{ option_recipes : inventory_item_id
    orders ||--o{ stock_reservations : order_id
    inventory_batches ||--o{ stock_reservations : batch_id
    users ||--o{ stock_reservations : reserved_by
    orders |o--o| waste_records : order_id
    inventory_batches |o--o{ waste_records : batch_id
    units_of_measure ||--o{ waste_records : unit_id
    users ||--o{ waste_records : recorded_by
    inventory_batches ||--o{ stock_movements : batch_id
    stock_reservations |o--o| stock_movements : reservation_id
    stock_receipt_items |o--o| stock_movements : receipt_item_id
    waste_records |o--o| stock_movements : waste_id
    users ||--o{ stock_movements : actor_id
```

## Notifications and audit

```mermaid
erDiagram
    users ||--o{ notifications : user_id
    orders |o--o{ notifications : order_id
    inventory_items |o--o{ notifications : inventory_item_id
    products |o--o{ notifications : product_id
    users |o--o{ activity_logs : actor_id
```

