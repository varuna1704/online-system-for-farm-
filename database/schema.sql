-- Online Farm database. Safe to run more than once, on a new or an existing database.
--   psql "$DATABASE_URL" -f database/schema.sql

CREATE TABLE IF NOT EXISTS users (
    user_id        SERIAL PRIMARY KEY,
    user_name      VARCHAR(50)  NOT NULL,
    user_pass      VARCHAR(255) NOT NULL,
    user_email     VARCHAR(150),
    contact_no     VARCHAR(20),
    user_add       VARCHAR(150),
    user_farmarea  VARCHAR(50),
    u_s_type       VARCHAR(50)
);
-- Widen columns that were too short in the old database (passwords were cut at 10 characters).
ALTER TABLE users ALTER COLUMN user_name TYPE VARCHAR(50);
ALTER TABLE users ALTER COLUMN user_pass TYPE VARCHAR(255);
ALTER TABLE users ALTER COLUMN user_email TYPE VARCHAR(150);
ALTER TABLE users ALTER COLUMN contact_no TYPE VARCHAR(20);
ALTER TABLE users ALTER COLUMN user_add TYPE VARCHAR(150);
ALTER TABLE users ALTER COLUMN u_s_type TYPE VARCHAR(50);
ALTER TABLE users ADD COLUMN IF NOT EXISTS full_name VARCHAR(100) NOT NULL DEFAULT '';
ALTER TABLE users ADD COLUMN IF NOT EXISTS is_admin BOOLEAN NOT NULL DEFAULT FALSE;
ALTER TABLE users ADD COLUMN IF NOT EXISTS created_at TIMESTAMPTZ NOT NULL DEFAULT now();
DO $$ BEGIN
    CREATE UNIQUE INDEX IF NOT EXISTS users_name_unique ON users (lower(user_name));
EXCEPTION WHEN unique_violation THEN
    RAISE NOTICE 'Some usernames appear twice. Rename them, then run this file again.';
END $$;

CREATE TABLE IF NOT EXISTS products (
    product_id     SERIAL PRIMARY KEY,
    product_name   VARCHAR(120) NOT NULL,
    product_price  INTEGER NOT NULL,
    product_image  VARCHAR(100)
);
ALTER TABLE products ALTER COLUMN product_name TYPE VARCHAR(120);
ALTER TABLE products ALTER COLUMN product_image TYPE VARCHAR(100);
ALTER TABLE products ADD COLUMN IF NOT EXISTS description TEXT NOT NULL DEFAULT '';
ALTER TABLE products ADD COLUMN IF NOT EXISTS active BOOLEAN NOT NULL DEFAULT TRUE;
-- Uploaded photos live in the database, because Vercel does not keep uploaded files.
ALTER TABLE products ADD COLUMN IF NOT EXISTS image_data BYTEA;
ALTER TABLE products ADD COLUMN IF NOT EXISTS image_type VARCHAR(20);
CREATE UNIQUE INDEX IF NOT EXISTS products_id_unique ON products (product_id);
CREATE UNIQUE INDEX IF NOT EXISTS users_id_unique ON users (user_id);

-- One cart per person. The old shared "cart" table is no longer used.
CREATE TABLE IF NOT EXISTS cart_items (
    user_id     INTEGER NOT NULL REFERENCES users (user_id) ON DELETE CASCADE,
    product_id  INTEGER NOT NULL REFERENCES products (product_id) ON DELETE CASCADE,
    quantity    INTEGER NOT NULL CHECK (quantity BETWEEN 1 AND 99),
    PRIMARY KEY (user_id, product_id)
);

CREATE TABLE IF NOT EXISTS orders (
    order_id      SERIAL PRIMARY KEY,
    user_id       INTEGER REFERENCES users (user_id) ON DELETE SET NULL,
    full_name     VARCHAR(100) NOT NULL,
    phone         VARCHAR(20)  NOT NULL,
    address       VARCHAR(300) NOT NULL,
    city          VARCHAR(100) NOT NULL,
    state         VARCHAR(60)  NOT NULL,
    pincode       VARCHAR(10)  NOT NULL,
    total_amount  INTEGER NOT NULL,
    status        VARCHAR(20) NOT NULL DEFAULT 'placed',
    created_at    TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE TABLE IF NOT EXISTS order_items (
    order_id      INTEGER NOT NULL REFERENCES orders (order_id) ON DELETE CASCADE,
    product_id    INTEGER REFERENCES products (product_id) ON DELETE SET NULL,
    product_name  VARCHAR(120) NOT NULL,
    price         INTEGER NOT NULL,
    quantity      INTEGER NOT NULL
);

CREATE TABLE IF NOT EXISTS sessions (
    id          CHAR(64) PRIMARY KEY,
    data        TEXT NOT NULL,
    expires_at  TIMESTAMPTZ NOT NULL
);

CREATE TABLE IF NOT EXISTS login_attempts (
    who  CHAR(64) NOT NULL,
    at   TIMESTAMPTZ NOT NULL DEFAULT now()
);
CREATE INDEX IF NOT EXISTS login_attempts_who ON login_attempts (who);

-- The two real products from the old shop, added only when the shop is empty.
INSERT INTO products (product_name, product_price, product_image, description)
SELECT * FROM (VALUES
    ('Zinc EDTA 12% micronutrient, 1 kg', 900, 'ft.jpeg', 'Chelated zinc for all crops. Use it where a soil test shows low zinc.'),
    ('Pomegranate plant food', 700, 'G1.jpeg', 'Organic fertilizer for pomegranate plants.')
) AS seed WHERE NOT EXISTS (SELECT 1 FROM products);
