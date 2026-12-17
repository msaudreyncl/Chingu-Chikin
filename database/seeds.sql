-- =============================================================
-- Chingu Chikin — Seed Data
-- All passwords: password_hash('password', PASSWORD_DEFAULT)
-- =============================================================

USE chingu_chikin;

-- ---------------------------------------------------------------
-- USERS  (1 admin, 1 staff, 3 customers)
-- ---------------------------------------------------------------
INSERT INTO users (name, email, password_hash, phone, role) VALUES
    ('Admin User',    'admin@chinguchikin.com',    '$2y$10$fa1KApckpnpRyWYm3b5ACuRODMprT/5lqtMoxHdXwE4c00z1GMbrm', '09171234567', 'admin'),
    ('Staff Member',  'staff@chinguchikin.com',    '$2y$10$fa1KApckpnpRyWYm3b5ACuRODMprT/5lqtMoxHdXwE4c00z1GMbrm', '09181234567', 'staff'),
    ('Kim Jisoo',     'jisoo@email.com',           '$2y$10$fa1KApckpnpRyWYm3b5ACuRODMprT/5lqtMoxHdXwE4c00z1GMbrm', '09191234567', 'customer'),
    ('Park Minjun',   'minjun@email.com',          '$2y$10$fa1KApckpnpRyWYm3b5ACuRODMprT/5lqtMoxHdXwE4c00z1GMbrm', '09201234567', 'customer'),
    ('Ana Santos',    'ana@email.com',             '$2y$10$fa1KApckpnpRyWYm3b5ACuRODMprT/5lqtMoxHdXwE4c00z1GMbrm', '09211234567', 'customer');

-- ---------------------------------------------------------------
-- CATEGORIES  (all 9)
-- ---------------------------------------------------------------
INSERT INTO categories (name, description, display_order) VALUES
    ('Boneless Chikin',      'Crispy boneless chicken pieces tossed in your choice of Korean-inspired sauces.',        1),
    ('Chikin Wings',         'Classic bone-in wings glazed with bold, flavorful Korean sauces.',                       2),
    ('Classic Chikin',       'Bone-in chicken pieces in traditional Korean fried chicken style.',                       3),
    ('Chikin Rice Meals',    'Complete Korean chicken rice meals served with steamed jasmine rice.',                    4),
    ('Chingu Bundles',       'Value bundles perfect for sharing — includes chicken, sides, and drinks.',               5),
    ('Fries and Loaded Fries','Golden crispy fries and over-the-top loaded fries with premium toppings.',              6),
    ('Korean Street Bites',  'Korean-inspired snack bites and street food favorites.',                                 7),
    ('Sides and Add-ons',    'Extra sides, dips, and add-ons to complete your Chingu Chikin experience.',              8),
    ('Beverages',            'Refreshing drinks to wash down all that crispy chicken goodness.',                        9);

-- ---------------------------------------------------------------
-- PRODUCTS
-- (category_id: 1=Boneless, 2=Wings, 3=Classic, 4=Rice Meals,
--              5=Bundles, 6=Fries, 7=Street Bites, 8=Sides, 9=Beverages)
-- ---------------------------------------------------------------
INSERT INTO products (category_id, name, description, image_path) VALUES
    -- Boneless Chikin (cat 1) — products 1–3
    (1, 'Boneless Chikin Bites',  'Bite-sized boneless chicken pieces, perfectly crispy outside and juicy inside.', 'public/assets/images/products/boneless-chikin-bites.png'),
    (1, 'Boneless Chikin Strips', 'Long, tender boneless strips with a golden crunch — great for dipping.', 'public/assets/images/products/boneless-chikin-strips.png'),
    (1, 'Boneless Chikin Platter','A shareable platter of boneless chikin with two sauce choices.', 'public/assets/images/products/boneless-chikin-platter.png'),

    -- Chikin Wings (cat 2) — products 4–5
    (2, 'Korean Wings',           'Classic bone-in wings with that signature Korean double-fry crunch.', 'public/assets/images/products/korean-wings.png'),
    (2, 'Party Wings',            'Big batch of wings for sharing — the more the merrier.', 'public/assets/images/products/party-wings.png'),

    -- Classic Chikin (cat 3) — products 6–7
    (3, 'Classic Chikin Pieces',  'Bone-in classic Korean fried chicken — crispy, juicy, and full of flavor.', 'public/assets/images/products/classic-chikin-pieces.png'),
    (3, 'Half-Half Classic',      'Half your favorite classic + half boneless in one box.', 'public/assets/images/products/half-half-classic.png'),

    -- Chikin Rice Meals (cat 4) — products 8–9
    (4, 'Boneless Chikin Rice',   'Boneless chikin bites over steamed jasmine rice with side salad.', 'public/assets/images/products/boneless-chikin-rice.png'),
    (4, 'Korean Wings Rice',      'Two Korean wings with steamed jasmine rice and kimchi slaw.', 'public/assets/images/products/korean-wings-rice.png'),

    -- Chingu Bundles (cat 5) — products 10–11
    (5, 'Chingu Double Bundle',   '8 pcs boneless + 4 wings + 2 large fries + 2 large drinks.', 'public/assets/images/products/chingu-double-bundle.png'),
    (5, 'Squad Bundle',           '12 pcs boneless + 6 wings + 3 large fries + 3 large drinks.', 'public/assets/images/products/squad-bundle.png'),

    -- Fries and Loaded Fries (cat 6) — products 12–14
    (6, 'Classic Fries',         'Golden, crispy thin-cut fries — a simple, satisfying side.', 'public/assets/images/products/classic-fries.png'),
    (6, 'Cheese Loaded Fries',   'Crispy fries smothered in creamy nacho cheese sauce and chili bits.', 'public/assets/images/products/cheese-loaded-fries.png'),
    (6, 'Korean BBQ Loaded Fries','Fries topped with bulgogi-flavored beef strips, spring onion, and cheese drizzle.', 'public/assets/images/products/korean-bbq-loaded-fries.png'),

    -- Korean Street Bites (cat 7) — products 15–17
    (7, 'Tteokbokki Bites',       'Mini rice cake bites tossed in spicy-sweet gochujang sauce.', 'public/assets/images/products/tteokbokki-bites.png'),
    (7, 'Corn Dog Skewers',       'Korean-style corn dogs with mozzarella filling on a stick.', 'public/assets/images/products/corn-dog-skewers.png'),
    (7, 'Popcorn Chikin',         'Tiny crispy popcorn chicken — snackable and addictive.', 'public/assets/images/products/popcorn-chikin.png'),

    -- Sides and Add-ons (cat 8) — products 18–20
    (8, 'Steamed Jasmine Rice',   'A serving of fluffy, perfectly steamed jasmine rice.', 'public/assets/images/products/steamed-jasmine-rice.png'),
    (8, 'Kimchi Slaw',            'House-made kimchi-spiced coleslaw — tangy and refreshing.', 'public/assets/images/products/kimchi-slaw.png'),
    (8, 'Dipping Sauce Set',      'Three house dipping sauces: Soy Garlic, Yangnyeom, and Ranch.', 'public/assets/images/products/dipping-sauce-set.png'),

    -- Beverages (cat 9) — products 21–23
    (9, 'Iced Lemon Tea',         'Freshly brewed black tea with real lemon juice over ice.', 'public/assets/images/products/iced-lemon-tea.png'),
    (9, 'Korean Sikhye',          'Traditional sweet rice punch — lightly fizzy and refreshing.', 'public/assets/images/products/korean-sikhye.png'),
    (9, 'Bottled Water',          'Chilled purified water — keep it simple.', 'public/assets/images/products/bottled-water.png');

-- ---------------------------------------------------------------
-- PRODUCT VARIANTS
-- Chicken products: piece_count > 0, max_flavors > 0
-- Non-chicken:      piece_count = 0, max_flavors = 0
-- ---------------------------------------------------------------
INSERT INTO product_variants (product_id, label, piece_count, base_price, max_flavors) VALUES
    -- Product 1: Boneless Chikin Bites
    (1,  '6 pcs',   6,  149.00, 1),
    (1,  '10 pcs', 10,  239.00, 2),
    (1,  '15 pcs', 15,  329.00, 2),

    -- Product 2: Boneless Chikin Strips
    (2,  '3 pcs',   3,  129.00, 1),
    (2,  '6 pcs',   6,  229.00, 2),

    -- Product 3: Boneless Chikin Platter
    (3,  '20 pcs', 20,  489.00, 3),

    -- Product 4: Korean Wings
    (4,  '3 pcs',   3,  139.00, 1),
    (4,  '6 pcs',   6,  259.00, 2),
    (4,  '9 pcs',   9,  369.00, 2),

    -- Product 5: Party Wings
    (5,  '12 pcs', 12,  479.00, 3),
    (5,  '18 pcs', 18,  699.00, 3),

    -- Product 6: Classic Chikin Pieces
    (6,  '2 pcs',   2,  129.00, 1),
    (6,  '4 pcs',   4,  239.00, 2),
    (6,  '6 pcs',   6,  339.00, 2),

    -- Product 7: Half-Half Classic
    (7,  '6 pcs',   6,  299.00, 2),

    -- Product 8: Boneless Chikin Rice (Rice Meals — max_flavors=0)
    (8,  'Regular', 0,  159.00, 0),

    -- Product 9: Korean Wings Rice (Rice Meals — max_flavors=0)
    (9,  'Regular', 0,  169.00, 0),

    -- Product 10: Chingu Double Bundle (Bundles — max_flavors=0)
    (10, 'Bundle',  0,  749.00, 0),

    -- Product 11: Squad Bundle (Bundles — max_flavors=0)
    (11, 'Bundle',  0, 1099.00, 0),

    -- Product 12: Classic Fries
    (12, 'Regular', 0,   69.00, 0),
    (12, 'Large',   0,   99.00, 0),

    -- Product 13: Cheese Loaded Fries
    (13, 'Regular', 0,  109.00, 0),
    (13, 'Large',   0,  149.00, 0),

    -- Product 14: Korean BBQ Loaded Fries
    (14, 'Regular', 0,  119.00, 0),
    (14, 'Large',   0,  159.00, 0),

    -- Product 15: Tteokbokki Bites (Street Bites)
    (15, 'Regular', 0,   99.00, 0),

    -- Product 16: Corn Dog Skewers
    (16, '1 pc',    0,   59.00, 0),
    (16, '3 pcs',   0,  159.00, 0),

    -- Product 17: Popcorn Chikin
    (17, 'Small',   0,   89.00, 0),
    (17, 'Large',   0,  139.00, 0),

    -- Product 18: Steamed Jasmine Rice (Sides)
    (18, 'Per serving', 0, 29.00, 0),

    -- Product 19: Kimchi Slaw
    (19, 'Side cup',    0, 39.00, 0),

    -- Product 20: Dipping Sauce Set
    (20, '3-sauce set', 0, 49.00, 0),

    -- Product 21: Iced Lemon Tea (Beverages)
    (21, 'Regular', 0,  59.00, 0),
    (21, 'Large',   0,  79.00, 0),

    -- Product 22: Korean Sikhye
    (22, 'Regular', 0,  65.00, 0),

    -- Product 23: Bottled Water
    (23, '500ml',   0,  35.00, 0);

-- ---------------------------------------------------------------
-- FLAVORS
-- Standard (is_premium=0, surcharge=0): 6 flavors
-- Premium (is_premium=1, surcharge>0):  2 flavors
-- ---------------------------------------------------------------
INSERT INTO flavors (name, is_premium, surcharge_amount) VALUES
    ('Soy Garlic',   FALSE,  0.00),
    ('Yangnyeom',    FALSE,  0.00),
    ('Original',     FALSE,  0.00),
    ('Honey Butter', FALSE,  0.00),
    ('Gochujang',    FALSE,  0.00),
    ('Sweet Chili',  FALSE,  0.00),
    ('Snow Cheese',  TRUE,  15.00),
    ('Salted Egg',   TRUE,  20.00);

-- ---------------------------------------------------------------
-- PRODUCT_FLAVORS  (all flavors mapped to all chicken products)
-- Chicken products: 1, 2, 3, 4, 5, 6, 7
-- Non-chicken products get no rows (max_flavors=0 means no picker shown)
-- ---------------------------------------------------------------
INSERT INTO product_flavors (product_id, flavor_id)
SELECT p.product_id, f.flavor_id
FROM products p
CROSS JOIN flavors f
WHERE p.product_id IN (1, 2, 3, 4, 5, 6, 7);

-- ---------------------------------------------------------------
-- PROMO CODES  (3 varied codes)
-- ---------------------------------------------------------------
INSERT INTO promo_codes (code, description, discount_type, discount_value, min_order_amount, max_uses, per_user_limit, valid_from, valid_until) VALUES
    ('WELCOME10',  '10% off your first order — one-time use per account.',    'percentage', 10.00,   0.00, 100, 1,    '2024-01-01', '2026-12-31'),
    ('CHIKIN50',   'Flat ₱50 off on orders ₱500 and above.',                 'flat',        50.00, 500.00,  50, NULL, '2024-01-01', '2026-12-31'),
    ('CHINGUDAY',  '15% off every Chingu Day — one use per customer per day.','percentage', 15.00, 300.00, NULL, 1,   '2024-01-01', '2026-12-31');

-- ---------------------------------------------------------------
-- SAMPLE ORDERS  (1 per customer, varied statuses)
-- ---------------------------------------------------------------
-- Order 1: Customer 3 (Kim Jisoo) — completed, used WELCOME10
INSERT INTO orders (user_id, order_reference, status, pickup_name, pickup_contact, pickup_type, promo_code_id, discount_amount, subtotal, total_amount, created_at)
VALUES (3, 'CC-20241215-0001', 'completed', 'Kim Jisoo', '09191234567', 'asap', 1, 23.90, 239.00, 215.10, '2024-12-15 12:30:00');

-- Order 2: Customer 4 (Park Minjun) — pending, used CHIKIN50
INSERT INTO orders (user_id, order_reference, status, pickup_name, pickup_contact, pickup_type, preferred_pickup_time, promo_code_id, discount_amount, subtotal, total_amount, notes)
VALUES (4, 'CC-20241215-0002', 'pending', 'Park Minjun', '09201234567', 'scheduled', '2024-12-15 15:00:00', 2, 50.00, 749.00, 699.00, 'Please include extra napkins.');

-- Order 3: Customer 5 (Ana Santos) — cancelled, no promo
INSERT INTO orders (user_id, order_reference, status, pickup_name, pickup_contact, pickup_type, discount_amount, subtotal, total_amount, cancelled_by, cancelled_at, cancellation_reason)
VALUES (5, 'CC-20241215-0003', 'cancelled', 'Ana Santos', '09211234567', 'asap', 0.00, 329.00, 329.00, 5, '2024-12-15 11:05:00', 'Changed my mind, ordering later.');

-- Order 4: Customer 3 (Kim Jisoo) — preparing, used CHINGUDAY
INSERT INTO orders (user_id, order_reference, status, pickup_name, pickup_contact, pickup_type, promo_code_id, discount_amount, subtotal, total_amount)
VALUES (3, 'CC-20241215-0004', 'preparing', 'Kim Jisoo', '09191234567', 'asap', 3, 44.85, 299.00, 254.15);

-- ---------------------------------------------------------------
-- ORDER ITEMS
-- ---------------------------------------------------------------
-- Items for Order 1 (order_id=1): 10pcs boneless bites (variant_id=2)
INSERT INTO order_items (order_id, variant_id, quantity, unit_price, flavor_surcharge, line_total)
VALUES (1, 2, 1, 239.00, 0.00, 239.00);

-- Items for Order 2 (order_id=2): Double Bundle (variant_id=19)
INSERT INTO order_items (order_id, variant_id, quantity, unit_price, flavor_surcharge, line_total)
VALUES (2, 19, 1, 749.00, 0.00, 749.00);

-- Items for Order 3 (order_id=3): 15pcs boneless bites (variant_id=3)
INSERT INTO order_items (order_id, variant_id, quantity, unit_price, flavor_surcharge, line_total)
VALUES (3, 3, 1, 329.00, 0.00, 329.00);

-- Items for Order 4 (order_id=4): Half-Half Classic 6pcs (variant_id=15) + premium flavor surcharge
INSERT INTO order_items (order_id, variant_id, quantity, unit_price, flavor_surcharge, line_total)
VALUES (4, 15, 1, 299.00, 45.00, 344.00);

-- ---------------------------------------------------------------
-- ORDER ITEM FLAVORS
-- ---------------------------------------------------------------
-- Order 1 Item 1 (order_item_id=1): 10 pcs, 2 flavors — Soy Garlic(1) 5pcs + Yangnyeom(2) 5pcs
INSERT INTO order_item_flavors (order_item_id, flavor_id, pieces_allocated, surcharge_per_piece, line_surcharge)
VALUES
    (1, 1, 5, 0.00, 0.00),
    (1, 2, 5, 0.00, 0.00);

-- Order 3 Item 3 (order_item_id=3): 15 pcs, 2 flavors — Original(3) 8pcs + Honey Butter(4) 7pcs
INSERT INTO order_item_flavors (order_item_id, flavor_id, pieces_allocated, surcharge_per_piece, line_surcharge)
VALUES
    (3, 3, 8, 0.00, 0.00),
    (3, 4, 7, 0.00, 0.00);

-- Order 4 Item 4 (order_item_id=4): 6 pcs, 2 flavors — Snow Cheese(7) 3pcs + Salted Egg(8) 3pcs
INSERT INTO order_item_flavors (order_item_id, flavor_id, pieces_allocated, surcharge_per_piece, line_surcharge)
VALUES
    (4, 7, 3, 15.00, 45.00),
    (4, 8, 3, 20.00, 60.00);

-- ---------------------------------------------------------------
-- PAYMENTS
-- ---------------------------------------------------------------
INSERT INTO payments (order_id, method, status, amount_due, amount_paid, paid_at, collected_by) VALUES
    (1, 'cash_on_pickup', 'paid',      215.10, 220.00, '2024-12-15 13:00:00', 2),
    (2, 'cash_on_pickup', 'pending',   699.00, NULL,   NULL,                  NULL),
    (3, 'cash_on_pickup', 'cancelled', 329.00, NULL,   NULL,                  NULL),
    (4, 'cash_on_pickup', 'pending',   254.15, NULL,   NULL,                  NULL);

-- ---------------------------------------------------------------
-- PROMO CODE USES
-- (Only active/non-cancelled redemptions — Order 3 was cancelled so
--  it has no promo, Order 2 and Order 4 are still active)
-- ---------------------------------------------------------------
-- Order 1: WELCOME10 used by Kim Jisoo
INSERT INTO promo_code_uses (promo_code_id, user_id, order_id) VALUES (1, 3, 1);
-- Order 2: CHIKIN50 used by Park Minjun
INSERT INTO promo_code_uses (promo_code_id, user_id, order_id) VALUES (2, 4, 2);
-- Order 4: CHINGUDAY used by Kim Jisoo
INSERT INTO promo_code_uses (promo_code_id, user_id, order_id) VALUES (3, 3, 4);

-- Update times_used to match actual insertions
UPDATE promo_codes SET times_used = 1 WHERE code = 'WELCOME10';
UPDATE promo_codes SET times_used = 1 WHERE code = 'CHIKIN50';
UPDATE promo_codes SET times_used = 1 WHERE code = 'CHINGUDAY';
