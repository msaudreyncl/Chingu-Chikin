-- =============================================================
-- Chingu Chikin — Seed Data
-- All passwords: password_hash('password', PASSWORD_DEFAULT)
-- =============================================================

USE chingu_chikin_dbms;

-- ---------------------------------------------------------------
-- USERS  (1 admin, 3 customers)
-- ---------------------------------------------------------------
INSERT INTO users (name, email, password_hash, phone, role) VALUES
    ('Admin User',    'admin@chinguchikin.com',    '$2y$10$fa1KApckpnpRyWYm3b5ACuRODMprT/5lqtMoxHdXwE4c00z1GMbrm', '09171234567', 'admin'),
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
-- ---------------------------------------------------------------
INSERT INTO product_variants (product_id, label, piece_count, base_price) VALUES
    -- Product 1: Boneless Chikin Bites
    (1,  '6 pcs',   6,  149.00),
    (1,  '10 pcs', 10,  239.00),
    (1,  '15 pcs', 15,  329.00),

    -- Product 2: Boneless Chikin Strips
    (2,  '3 pcs',   3,  129.00),
    (2,  '6 pcs',   6,  229.00),

    -- Product 3: Boneless Chikin Platter
    (3,  '20 pcs', 20,  489.00),

    -- Product 4: Korean Wings
    (4,  '3 pcs',   3,  139.00),
    (4,  '6 pcs',   6,  259.00),
    (4,  '9 pcs',   9,  369.00),

    -- Product 5: Party Wings
    (5,  '12 pcs', 12,  479.00),
    (5,  '18 pcs', 18,  699.00),

    -- Product 6: Classic Chikin Pieces
    (6,  '2 pcs',   2,  129.00),
    (6,  '4 pcs',   4,  239.00),
    (6,  '6 pcs',   6,  339.00),

    -- Product 7: Half-Half Classic
    (7,  '6 pcs',   6,  299.00),

    -- Product 8: Boneless Chikin Rice (Rice Meals — max_flavors=0)
    (8,  'Regular', 0,  159.00),

    -- Product 9: Korean Wings Rice (Rice Meals — max_flavors=0)
    (9,  'Regular', 0,  169.00),

    -- Product 10: Chingu Double Bundle (Bundles — max_flavors=0)
    (10, 'Bundle',  0,  749.00),

    -- Product 11: Squad Bundle (Bundles — max_flavors=0)
    (11, 'Bundle',  0, 1099.00),

    -- Product 12: Classic Fries
    (12, 'Regular', 0,   69.00),
    (12, 'Large',   0,   99.00),

    -- Product 13: Cheese Loaded Fries
    (13, 'Regular', 0,  109.00),
    (13, 'Large',   0,  149.00),

    -- Product 14: Korean BBQ Loaded Fries
    (14, 'Regular', 0,  119.00),
    (14, 'Large',   0,  159.00),

    -- Product 15: Tteokbokki Bites (Street Bites)
    (15, 'Regular', 0,   99.00),

    -- Product 16: Corn Dog Skewers
    (16, '1 pc',    0,   59.00),
    (16, '3 pcs',   0,  159.00),

    -- Product 17: Popcorn Chikin
    (17, 'Small',   0,   89.00),
    (17, 'Large',   0,  139.00),

    -- Product 18: Steamed Jasmine Rice (Sides)
    (18, 'Per serving', 0, 29.00),

    -- Product 19: Kimchi Slaw
    (19, 'Side cup',    0, 39.00),

    -- Product 20: Dipping Sauce Set
    (20, '3-sauce set', 0, 49.00),

    -- Product 21: Iced Lemon Tea (Beverages)
    (21, 'Regular', 0,  59.00),
    (21, 'Large',   0,  79.00),

    -- Product 22: Korean Sikhye
    (22, 'Regular', 0,  65.00),

    -- Product 23: Bottled Water
    (23, '500ml',   0,  35.00);


-- Flavored serving sizes are selectable product variants.
INSERT INTO product_variants (product_id, label, piece_count, base_price)
SELECT v.product_id, CONCAT(v.label, ' / ', f.flavor), v.piece_count,
       v.base_price + v.piece_count * f.surcharge
FROM product_variants v
CROSS JOIN (
    SELECT 'Soy Garlic' AS flavor, 0 AS surcharge
    UNION ALL SELECT 'Yangnyeom', 0
    UNION ALL SELECT 'Honey Butter', 0
    UNION ALL SELECT 'Gochujang', 0
    UNION ALL SELECT 'Sweet Chili', 0
    UNION ALL SELECT 'Snow Cheese', 15
    UNION ALL SELECT 'Salted Egg', 20
) f
WHERE v.product_id BETWEEN 1 AND 7;

UPDATE product_variants
SET label = CONCAT(label, ' / Original')
WHERE product_id BETWEEN 1 AND 7 AND label NOT LIKE '% / %';
