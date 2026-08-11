-- sql_file/migrations.sql
-- Run this against your existing database to add missing tables and columns.
-- Safe to run on an existing database (uses IF NOT EXISTS / IF NOT EXISTS).

-- 1. Add is_admin column to users (if not already present)
DO $$
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.columns
        WHERE table_name = 'users' AND column_name = 'is_admin'
    ) THEN
        ALTER TABLE users ADD COLUMN is_admin BOOLEAN NOT NULL DEFAULT FALSE;
    END IF;
END
$$;

-- 2. Add phone column to users (if not already present)
DO $$
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.columns
        WHERE table_name = 'users' AND column_name = 'phone'
    ) THEN
        ALTER TABLE users ADD COLUMN phone VARCHAR(20);
    END IF;
END
$$;

-- 3. Add created_at column to users (if not already present)
DO $$
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.columns
        WHERE table_name = 'users' AND column_name = 'created_at'
    ) THEN
        ALTER TABLE users ADD COLUMN created_at TIMESTAMP DEFAULT NOW();
    END IF;
END
$$;

-- 4. Add user_id to cart (so cart is per-user, not shared)
DO $$
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.columns
        WHERE table_name = 'cart' AND column_name = 'user_id'
    ) THEN
        ALTER TABLE cart ADD COLUMN user_id INTEGER REFERENCES users(id) ON DELETE CASCADE;
    END IF;
END
$$;

-- 5. Create orders table (missing from original schema)
CREATE TABLE IF NOT EXISTS orders (
    id               SERIAL PRIMARY KEY,
    user_id          INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    full_name        VARCHAR(100) NOT NULL,
    phone            VARCHAR(20)  NOT NULL,
    address          TEXT         NOT NULL,
    city             VARCHAR(100) NOT NULL,
    pincode          VARCHAR(10)  NOT NULL,
    payment_method   VARCHAR(20)  NOT NULL DEFAULT 'cod',
    total_amount     NUMERIC(10,2) NOT NULL,
    status           VARCHAR(30)  NOT NULL DEFAULT 'pending',
    created_at       TIMESTAMP    NOT NULL DEFAULT NOW()
);

-- 6. Create order_items table (line items per order)
CREATE TABLE IF NOT EXISTS order_items (
    id           SERIAL PRIMARY KEY,
    order_id     INTEGER NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
    product_name VARCHAR(200) NOT NULL,
    quantity     INTEGER      NOT NULL,
    price        NUMERIC(10,2) NOT NULL
);

-- 7. Add stock column to products (if not already present)
DO $$
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.columns
        WHERE table_name = 'products' AND column_name = 'stock'
    ) THEN
        ALTER TABLE products ADD COLUMN stock INTEGER NOT NULL DEFAULT 0;
    END IF;
END
$$;

-- 8. Add created_at to products (if not already present)
DO $$
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.columns
        WHERE table_name = 'products' AND column_name = 'created_at'
    ) THEN
        ALTER TABLE products ADD COLUMN created_at TIMESTAMP DEFAULT NOW();
    END IF;
END
$$;

-- 9. Useful indexes for performance
CREATE INDEX IF NOT EXISTS idx_cart_user_id     ON cart(user_id);
CREATE INDEX IF NOT EXISTS idx_orders_user_id   ON orders(user_id);
CREATE INDEX IF NOT EXISTS idx_order_items_order ON order_items(order_id);

-- To promote a user to admin (replace the email):
-- UPDATE users SET is_admin = TRUE WHERE email = 'your-admin@email.com';
