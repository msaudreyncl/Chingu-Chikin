-- =============================================================
-- Chingu Chikin — Database Schema
-- Engine: InnoDB | Charset: utf8mb4 | Collation: utf8mb4_unicode_ci
-- =============================================================

CREATE DATABASE IF NOT EXISTS chingu_chikin_dbms
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE chingu_chikin_dbms;

-- ---------------------------------------------------------------
-- 1. users
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    user_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(120)  NOT NULL,
    email         VARCHAR(180)  NOT NULL UNIQUE,
    password_hash VARCHAR(255)  NOT NULL,
    phone         VARCHAR(20)   NULL,
    role          ENUM('customer','admin') NOT NULL DEFAULT 'customer',
    is_active     BOOLEAN       NOT NULL DEFAULT TRUE,
    created_at    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------
-- 2. categories
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
    category_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(100)  NOT NULL,
    description   TEXT          NULL,
    image_path    VARCHAR(255)  NULL,
    display_order INT           NOT NULL DEFAULT 0,
    is_active     BOOLEAN       NOT NULL DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------
-- 3. products
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS products (
    product_id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id   INT UNSIGNED  NOT NULL,
    name          VARCHAR(150)  NOT NULL,
    description   TEXT          NULL,
    image_path    VARCHAR(255)  NOT NULL DEFAULT 'public/assets/images/placeholder.jpg',
    is_available  BOOLEAN       NOT NULL DEFAULT TRUE,
    created_at    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category
        FOREIGN KEY (category_id) REFERENCES categories(category_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_products_category (category_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------
-- 4. product_variants
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS product_variants (
    variant_id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id    INT UNSIGNED  NOT NULL,
    label         VARCHAR(80)   NOT NULL,
    piece_count   INT           NOT NULL DEFAULT 0,
    base_price    DECIMAL(10,2) NOT NULL,
    is_available  BOOLEAN       NOT NULL DEFAULT TRUE,
    CONSTRAINT fk_variants_product
        FOREIGN KEY (product_id) REFERENCES products(product_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    INDEX idx_variants_product (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;




-- ---------------------------------------------------------------
-- 5. orders
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS orders (
    order_id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id               INT UNSIGNED  NOT NULL,
    order_reference       VARCHAR(20)   NOT NULL UNIQUE,
    status                ENUM('pending','preparing','ready','completed','cancelled')
                              NOT NULL DEFAULT 'pending',
    pickup_name           VARCHAR(120)  NOT NULL,
    pickup_contact        VARCHAR(20)   NOT NULL,
    pickup_type           ENUM('asap','scheduled') NOT NULL DEFAULT 'asap',
    preferred_pickup_time DATETIME      NULL,
    discount_amount       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    subtotal              DECIMAL(10,2) NOT NULL,
    total_amount          DECIMAL(10,2) NOT NULL,
    notes                 TEXT          NULL,
    cancelled_by          INT UNSIGNED  NULL,
    cancelled_at          TIMESTAMP     NULL,
    cancellation_reason   TEXT          NULL,
    created_at            TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at            TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_user
        FOREIGN KEY (user_id) REFERENCES users(user_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_orders_cancelled_by
        FOREIGN KEY (cancelled_by) REFERENCES users(user_id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    INDEX idx_orders_user    (user_id),
    INDEX idx_orders_status  (status),
    INDEX idx_orders_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------
-- 6. order_items
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS order_items (
    order_item_id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id         INT UNSIGNED  NOT NULL,
    variant_id       INT UNSIGNED  NOT NULL,
    variant_label    VARCHAR(255)  NOT NULL,
    quantity         INT           NOT NULL,
    unit_price       DECIMAL(10,2) NOT NULL,
    line_total       DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_items_order
        FOREIGN KEY (order_id) REFERENCES orders(order_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_items_variant
        FOREIGN KEY (variant_id) REFERENCES product_variants(variant_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_items_order (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ---------------------------------------------------------------
-- 7. payments
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS payments (
    payment_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id     INT UNSIGNED  NOT NULL UNIQUE,
    method       ENUM('cash_on_pickup') NOT NULL DEFAULT 'cash_on_pickup',
    status       ENUM('pending','paid','cancelled') NOT NULL DEFAULT 'pending',
    amount_due   DECIMAL(10,2) NOT NULL,
    amount_paid  DECIMAL(10,2) NULL,
    paid_at      TIMESTAMP     NULL,
    collected_by INT UNSIGNED  NULL,
    CONSTRAINT fk_payments_order
        FOREIGN KEY (order_id) REFERENCES orders(order_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_payments_collector
        FOREIGN KEY (collected_by) REFERENCES users(user_id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
