-- ============================================================
-- CRAVINGO BITE RUSH — Full database (all tables)
-- Run in: Supabase Dashboard → SQL Editor → New query → Run
-- Project: vjdlktpozthgdxcxytqg
-- Safe to re-run: CREATE IF NOT EXISTS / DROP POLICY IF EXISTS
-- ============================================================

CREATE EXTENSION IF NOT EXISTS "pgcrypto";

-- ------------------------------------------------------------
-- 1. USERS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.users (
    id            TEXT PRIMARY KEY,
    name          TEXT DEFAULT '',
    first_name    TEXT DEFAULT '',
    last_name     TEXT DEFAULT '',
    email         TEXT UNIQUE,
    phone         TEXT,
    password_hash TEXT DEFAULT '',
    address       TEXT DEFAULT '',
    city          TEXT DEFAULT '',
    pincode       TEXT DEFAULT '',
    profile_photo TEXT,
    is_active     BOOLEAN DEFAULT TRUE,
    created_at    TIMESTAMPTZ DEFAULT NOW(),
    updated_at    TIMESTAMPTZ DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_users_email ON public.users(email);
CREATE INDEX IF NOT EXISTS idx_users_phone ON public.users(phone);

-- ------------------------------------------------------------
-- 2. RESTAURANTS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.restaurants (
    id                  TEXT PRIMARY KEY,
    name                TEXT NOT NULL,
    cuisine_type        TEXT,
    restaurant_type     TEXT DEFAULT 'dine_in_delivery',
    description         TEXT,
    owner_name          TEXT,
    phone               TEXT,
    email               TEXT,
    password_hash       TEXT,
    address             TEXT,
    city                TEXT,
    pincode             TEXT,
    avg_delivery_time   INTEGER DEFAULT 30,
    min_order_amount    NUMERIC(10,2) DEFAULT 0.00,
    commission_pct      NUMERIC(5,2) DEFAULT 18.00,
    rating              NUMERIC(3,1) DEFAULT 0.0,
    total_reviews       INTEGER DEFAULT 0,
    gst_number          TEXT,
    bank_account_name   TEXT,
    bank_name           TEXT,
    bank_account_number TEXT,
    bank_ifsc           TEXT,
    logo_url            TEXT,
    is_open             BOOLEAN DEFAULT TRUE,
    is_active           BOOLEAN DEFAULT TRUE,
    active_since        TEXT,
    created_at          TIMESTAMPTZ DEFAULT NOW(),
    updated_at          TIMESTAMPTZ DEFAULT NOW()
);

-- ------------------------------------------------------------
-- 3. RIDERS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.riders (
    id                 TEXT PRIMARY KEY,
    first_name         TEXT,
    last_name          TEXT,
    name               TEXT,
    email              TEXT,
    phone              TEXT,
    password_hash      TEXT,
    date_of_birth      DATE,
    address            TEXT,
    city               TEXT,
    profile_photo_url  TEXT,
    profile_image      TEXT,
    aadhaar_number     TEXT,
    pan_number         TEXT,
    driving_license_no TEXT,
    license_number     TEXT,
    vehicle_type       TEXT DEFAULT 'bike',
    vehicle_number     TEXT,
    vehicle_model      TEXT,
    is_online          BOOLEAN DEFAULT FALSE,
    is_available       BOOLEAN DEFAULT FALSE,
    is_verified        BOOLEAN DEFAULT FALSE,
    is_active          BOOLEAN DEFAULT TRUE,
    auth_user_id       TEXT,
    rating             NUMERIC(3,1) DEFAULT 5.0,
    total_ratings      INTEGER DEFAULT 0,
    acceptance_rate    NUMERIC(5,2) DEFAULT 100.0,
    on_time_rate       NUMERIC(5,2) DEFAULT 100.0,
    created_at         TIMESTAMPTZ DEFAULT NOW(),
    updated_at         TIMESTAMPTZ DEFAULT NOW()
);

-- ------------------------------------------------------------
-- 4. ORDERS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.orders (
    id                         TEXT PRIMARY KEY,
    order_code                 TEXT UNIQUE NOT NULL,
    user_id                    TEXT,
    customer_name              TEXT,
    customer_phone             TEXT,
    customer_address           TEXT,
    delivery_address           TEXT,
    delivery_city              TEXT,
    landmark                   TEXT,
    restaurant_id              TEXT,
    restaurant_name            TEXT,
    restaurant_address         TEXT,
    restaurant_phone           TEXT,
    subtotal                   NUMERIC(10,2) DEFAULT 0.00,
    delivery_fee               NUMERIC(10,2) DEFAULT 40.00,
    tax_amount                 NUMERIC(10,2) DEFAULT 0.00,
    total_amount               NUMERIC(10,2) DEFAULT 0.00,
    payment_method             TEXT DEFAULT 'Cash on Delivery',
    payment_status             TEXT DEFAULT 'pending',
    cashfree_order_id          TEXT,
    cashfree_payment_id        TEXT,
    delivery_otp               TEXT,
    status                     TEXT DEFAULT 'pending',
    order_status               TEXT DEFAULT 'pending',
    visible_to_rider           BOOLEAN DEFAULT FALSE,
    awaiting_restaurant_accept BOOLEAN DEFAULT TRUE,
    rider_id                   TEXT,
    items                      JSONB DEFAULT '[]'::jsonb,
    placed_at                  TIMESTAMPTZ DEFAULT NOW(),
    accepted_at                TIMESTAMPTZ,
    preparing_at               TIMESTAMPTZ,
    ready_at                   TIMESTAMPTZ,
    picked_at                  TIMESTAMPTZ,
    delivered_at               TIMESTAMPTZ,
    paid_at                    TIMESTAMPTZ,
    created_at                 TIMESTAMPTZ DEFAULT NOW(),
    updated_at                 TIMESTAMPTZ DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_orders_order_code ON public.orders(order_code);
CREATE INDEX IF NOT EXISTS idx_orders_user_id ON public.orders(user_id);
CREATE INDEX IF NOT EXISTS idx_orders_status ON public.orders(status);
CREATE INDEX IF NOT EXISTS idx_orders_created_at ON public.orders(created_at DESC);

-- ------------------------------------------------------------
-- 5. ORDER ITEMS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.order_items (
    id           BIGSERIAL PRIMARY KEY,
    order_code   TEXT,
    item_name    TEXT NOT NULL,
    item_price   NUMERIC(10,2) NOT NULL,
    quantity     INTEGER NOT NULL DEFAULT 1,
    subtotal     NUMERIC(10,2) NOT NULL,
    created_at   TIMESTAMPTZ DEFAULT NOW()
);

-- ------------------------------------------------------------
-- 6. TABLE BOOKINGS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.table_bookings (
    id              TEXT PRIMARY KEY,
    booking_id      TEXT UNIQUE,
    restaurant_name TEXT NOT NULL,
    restaurant_id   TEXT,
    user_id         TEXT,
    customer_name   TEXT NOT NULL,
    customer_phone  TEXT NOT NULL,
    customer_email  TEXT,
    booking_date    DATE NOT NULL,
    booking_time    TEXT NOT NULL,
    guests          TEXT DEFAULT '2 Guests',
    guest_count     INTEGER DEFAULT 2,
    table_type      TEXT,
    seats           TEXT,
    special_request TEXT,
    status          TEXT DEFAULT 'pending',
    created_at      TIMESTAMPTZ DEFAULT NOW(),
    updated_at      TIMESTAMPTZ DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_table_bookings_phone ON public.table_bookings(customer_phone);

-- ------------------------------------------------------------
-- 7. DINING BOOKINGS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.dining_bookings (
    id                 TEXT PRIMARY KEY,
    booking_code       TEXT UNIQUE,
    restaurant_name    TEXT NOT NULL,
    restaurant_id      TEXT,
    user_id            TEXT,
    customer_name      TEXT NOT NULL,
    customer_phone     TEXT NOT NULL,
    customer_email     TEXT,
    booking_date       DATE NOT NULL,
    booking_time       TEXT NOT NULL,
    guests             TEXT DEFAULT '2 Guests',
    seating_preference TEXT DEFAULT 'Standard',
    special_request    TEXT,
    status             TEXT DEFAULT 'confirmed',
    created_at         TIMESTAMPTZ DEFAULT NOW(),
    updated_at         TIMESTAMPTZ DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_dining_bookings_phone ON public.dining_bookings(customer_phone);
CREATE INDEX IF NOT EXISTS idx_dining_bookings_user_id ON public.dining_bookings(user_id);

-- ------------------------------------------------------------
-- 8. CONTACT MESSAGES
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.contact_messages (
    id         TEXT PRIMARY KEY,
    name       TEXT NOT NULL,
    email      TEXT NOT NULL,
    phone      TEXT,
    subject    TEXT,
    message    TEXT NOT NULL,
    status     TEXT DEFAULT 'unread',
    created_at TIMESTAMPTZ DEFAULT NOW()
);

-- ------------------------------------------------------------
-- 9. RIDER EARNINGS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.rider_earnings (
    id              TEXT PRIMARY KEY,
    rider_id        TEXT,
    order_code      TEXT,
    order_date      DATE DEFAULT CURRENT_DATE,
    base_earning    NUMERIC(10,2) DEFAULT 0.00,
    incentive_bonus NUMERIC(10,2) DEFAULT 0.00,
    rain_bonus      NUMERIC(10,2) DEFAULT 0.00,
    peak_hour_bonus NUMERIC(10,2) DEFAULT 0.00,
    total_earning   NUMERIC(10,2) DEFAULT 0.00,
    payout_status   TEXT DEFAULT 'pending',
    created_at      TIMESTAMPTZ DEFAULT NOW()
);

-- ------------------------------------------------------------
-- 10. RESTAURANT EARNINGS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.restaurant_earnings (
    id                TEXT PRIMARY KEY,
    restaurant_id     TEXT,
    order_code        TEXT,
    earning_date      DATE DEFAULT CURRENT_DATE,
    gross_amount      NUMERIC(10,2) DEFAULT 0.00,
    commission_pct    NUMERIC(5,2) DEFAULT 18.00,
    commission_amount NUMERIC(10,2) DEFAULT 0.00,
    net_amount        NUMERIC(10,2) DEFAULT 0.00,
    payout_status     TEXT DEFAULT 'pending',
    created_at        TIMESTAMPTZ DEFAULT NOW()
);

-- ------------------------------------------------------------
-- 11. MENU ITEMS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.menu_items (
    id            TEXT PRIMARY KEY,
    restaurant_id TEXT,
    name          TEXT NOT NULL,
    price         NUMERIC(10,2) DEFAULT 0.00,
    description   TEXT,
    category      TEXT,
    image_url     TEXT,
    available     BOOLEAN DEFAULT TRUE,
    created_at    TIMESTAMPTZ DEFAULT NOW(),
    updated_at    TIMESTAMPTZ DEFAULT NOW()
);

-- ------------------------------------------------------------
-- ROW LEVEL SECURITY
-- PHP backend uses the publishable/anon key, so anon needs CRUD.
-- ------------------------------------------------------------
DO $$
DECLARE
    t TEXT;
BEGIN
    FOREACH t IN ARRAY ARRAY[
        'users', 'restaurants', 'riders', 'orders', 'order_items',
        'table_bookings', 'dining_bookings', 'contact_messages',
        'rider_earnings', 'restaurant_earnings', 'menu_items'
    ]
    LOOP
        EXECUTE format('ALTER TABLE public.%I ENABLE ROW LEVEL SECURITY', t);
        EXECUTE format('DROP POLICY IF EXISTS "anon_all_%s" ON public.%I', t, t);
        EXECUTE format(
            'CREATE POLICY "anon_all_%s" ON public.%I FOR ALL TO anon USING (true) WITH CHECK (true)',
            t, t
        );
        EXECUTE format('DROP POLICY IF EXISTS "Public full access on %s" ON public.%I', t, t);
        EXECUTE format(
            'CREATE POLICY "Public full access on %s" ON public.%I FOR ALL USING (true) WITH CHECK (true)',
            t, t
        );
    END LOOP;
END $$;

-- Realtime (ignore if already added)
DO $$ BEGIN
    ALTER PUBLICATION supabase_realtime ADD TABLE public.orders;
EXCEPTION WHEN duplicate_object THEN NULL;
END $$;
DO $$ BEGIN
    ALTER PUBLICATION supabase_realtime ADD TABLE public.table_bookings;
EXCEPTION WHEN duplicate_object THEN NULL;
END $$;
DO $$ BEGIN
    ALTER PUBLICATION supabase_realtime ADD TABLE public.dining_bookings;
EXCEPTION WHEN duplicate_object THEN NULL;
END $$;
