-- ============================================================
-- CRAVINGO BITE RUSH — Supabase PostgreSQL Schema & Realtime Setup
-- Master migration script for Supabase SQL Editor
-- Run this in your Supabase Project: SQL Editor -> New Query -> Run
-- ============================================================

-- Enable pgcrypto for UUIDs / hashing if needed
CREATE EXTENSION IF NOT EXISTS "pgcrypto";

-- ------------------------------------------------------------
-- 1. USERS TABLE
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.users (
    id            TEXT PRIMARY KEY,
    first_name    TEXT,
    last_name     TEXT,
    name          TEXT,
    email         TEXT UNIQUE,
    phone         TEXT,
    password_hash TEXT,
    address       TEXT,
    city          TEXT,
    pincode       TEXT,
    profile_photo TEXT,
    is_active     BOOLEAN DEFAULT TRUE,
    created_at    TIMESTAMPTZ DEFAULT NOW(),
    updated_at    TIMESTAMPTZ DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_users_email ON public.users(email);
CREATE INDEX IF NOT EXISTS idx_users_phone ON public.users(phone);

-- ------------------------------------------------------------
-- 2. RESTAURANTS TABLE
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.restaurants (
    id                  TEXT PRIMARY KEY,
    name                TEXT NOT NULL,
    cuisine_type        TEXT,
    restaurant_type     TEXT DEFAULT 'dine_in_delivery',
    description         TEXT,
    owner_name          TEXT,
    phone               TEXT,
    email               TEXT UNIQUE,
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

-- Seed default demo restaurant if empty
INSERT INTO public.restaurants (id, name, cuisine_type, owner_name, email, phone, password_hash, address, city, is_open, is_active)
VALUES (
    'demo_pizza_palace',
    'Pizza Palace',
    'Italian, Pizza, Fast Food',
    'Rajesh Sharma',
    'restaurant@cravingo.com',
    '9876543210',
    '$2y$10$wO0L6bN0Zk2s0x8k7l0gvef0K5jG2jN5j.mO4Hq1cQ8fN6n7L6K6K', -- partner123
    'Shop 12, Food Street, Main Market',
    'Mumbai',
    TRUE,
    TRUE
)
ON CONFLICT (id) DO NOTHING;

-- ------------------------------------------------------------
-- 3. RIDERS TABLE
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.riders (
    id                TEXT PRIMARY KEY,
    first_name        TEXT,
    last_name         TEXT,
    name              TEXT,
    email             TEXT UNIQUE,
    phone             TEXT UNIQUE,
    password_hash     TEXT,
    date_of_birth     DATE,
    address           TEXT,
    city              TEXT,
    profile_photo_url TEXT,
    aadhaar_number    TEXT,
    pan_number        TEXT,
    driving_license_no TEXT,
    vehicle_type      TEXT DEFAULT 'bike',
    vehicle_number    TEXT,
    vehicle_model     TEXT,
    is_online         BOOLEAN DEFAULT FALSE,
    is_verified       BOOLEAN DEFAULT FALSE,
    is_active         BOOLEAN DEFAULT TRUE,
    rating            NUMERIC(3,1) DEFAULT 5.0,
    total_ratings     INTEGER DEFAULT 0,
    acceptance_rate   NUMERIC(5,2) DEFAULT 100.0,
    on_time_rate      NUMERIC(5,2) DEFAULT 100.0,
    created_at        TIMESTAMPTZ DEFAULT NOW(),
    updated_at        TIMESTAMPTZ DEFAULT NOW()
);

-- ------------------------------------------------------------
-- 4. ORDERS TABLE (Unified Order Record)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.orders (
    id                       TEXT PRIMARY KEY,
    order_code               TEXT UNIQUE NOT NULL,
    user_id                  TEXT,
    customer_name            TEXT,
    customer_phone           TEXT,
    customer_address         TEXT,
    delivery_address         TEXT,
    delivery_city            TEXT,
    landmark                 TEXT,
    restaurant_id            TEXT,
    restaurant_name          TEXT,
    restaurant_address       TEXT,
    restaurant_phone         TEXT,
    subtotal                 NUMERIC(10,2) DEFAULT 0.00,
    delivery_fee             NUMERIC(10,2) DEFAULT 40.00,
    tax_amount               NUMERIC(10,2) DEFAULT 0.00,
    total_amount             NUMERIC(10,2) DEFAULT 0.00,
    payment_method           TEXT DEFAULT 'Cash on Delivery',
    payment_status           TEXT DEFAULT 'pending',
    cashfree_order_id        TEXT,
    cashfree_payment_id      TEXT,
    delivery_otp             TEXT,
    status                   TEXT DEFAULT 'pending',
    order_status             TEXT DEFAULT 'pending',
    visible_to_rider         BOOLEAN DEFAULT FALSE,
    awaiting_restaurant_accept BOOLEAN DEFAULT TRUE,
    rider_id                 TEXT,
    items                    JSONB DEFAULT '[]'::jsonb,
    placed_at                TIMESTAMPTZ DEFAULT NOW(),
    accepted_at              TIMESTAMPTZ,
    preparing_at             TIMESTAMPTZ,
    ready_at                 TIMESTAMPTZ,
    picked_at                TIMESTAMPTZ,
    delivered_at             TIMESTAMPTZ,
    paid_at                  TIMESTAMPTZ,
    created_at               TIMESTAMPTZ DEFAULT NOW(),
    updated_at               TIMESTAMPTZ DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_orders_order_code ON public.orders(order_code);
CREATE INDEX IF NOT EXISTS idx_orders_user_id ON public.orders(user_id);
CREATE INDEX IF NOT EXISTS idx_orders_status ON public.orders(status);
CREATE INDEX IF NOT EXISTS idx_orders_created_at ON public.orders(created_at DESC);

-- ------------------------------------------------------------
-- 5. ORDER ITEMS TABLE (Optional detail normalization)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.order_items (
    id           BIGSERIAL PRIMARY KEY,
    order_code   TEXT REFERENCES public.orders(order_code) ON DELETE CASCADE,
    item_name    TEXT NOT NULL,
    item_price   NUMERIC(10,2) NOT NULL,
    quantity     INTEGER NOT NULL DEFAULT 1,
    subtotal     NUMERIC(10,2) NOT NULL,
    created_at   TIMESTAMPTZ DEFAULT NOW()
);

-- ------------------------------------------------------------
-- 6. TABLE BOOKINGS (Hotel / Restaurant Table Bookings)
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
-- 7. DINING BOOKINGS (Dining Out Reservations)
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
-- ROW LEVEL SECURITY (RLS) POLICIES
-- Enabling access for anon and service_role API requests
-- ------------------------------------------------------------
ALTER TABLE public.users ENABLE ROW LEVEL SECURITY;
CREATE POLICY "Public full access on users" ON public.users FOR ALL USING (true) WITH CHECK (true);

ALTER TABLE public.restaurants ENABLE ROW LEVEL SECURITY;
CREATE POLICY "Public full access on restaurants" ON public.restaurants FOR ALL USING (true) WITH CHECK (true);

ALTER TABLE public.riders ENABLE ROW LEVEL SECURITY;
CREATE POLICY "Public full access on riders" ON public.riders FOR ALL USING (true) WITH CHECK (true);

ALTER TABLE public.orders ENABLE ROW LEVEL SECURITY;
CREATE POLICY "Public full access on orders" ON public.orders FOR ALL USING (true) WITH CHECK (true);

ALTER TABLE public.order_items ENABLE ROW LEVEL SECURITY;
CREATE POLICY "Public full access on order_items" ON public.order_items FOR ALL USING (true) WITH CHECK (true);

ALTER TABLE public.table_bookings ENABLE ROW LEVEL SECURITY;
CREATE POLICY "Public full access on table_bookings" ON public.table_bookings FOR ALL USING (true) WITH CHECK (true);

ALTER TABLE public.dining_bookings ENABLE ROW LEVEL SECURITY;
CREATE POLICY "Public full access on dining_bookings" ON public.dining_bookings FOR ALL USING (true) WITH CHECK (true);

ALTER TABLE public.contact_messages ENABLE ROW LEVEL SECURITY;
CREATE POLICY "Public full access on contact_messages" ON public.contact_messages FOR ALL USING (true) WITH CHECK (true);

ALTER TABLE public.rider_earnings ENABLE ROW LEVEL SECURITY;
CREATE POLICY "Public full access on rider_earnings" ON public.rider_earnings FOR ALL USING (true) WITH CHECK (true);

ALTER TABLE public.restaurant_earnings ENABLE ROW LEVEL SECURITY;
CREATE POLICY "Public full access on restaurant_earnings" ON public.restaurant_earnings FOR ALL USING (true) WITH CHECK (true);

ALTER TABLE public.menu_items ENABLE ROW LEVEL SECURITY;
DROP POLICY IF EXISTS "Public full access on menu_items" ON public.menu_items;
CREATE POLICY "Public full access on menu_items" ON public.menu_items FOR ALL USING (true) WITH CHECK (true);

-- ------------------------------------------------------------
-- REALTIME SUBSCRIPTIONS
-- Enables instant live updates in restaurant dashboard & user tracking
-- ------------------------------------------------------------
ALTER PUBLICATION supabase_realtime ADD TABLE public.orders;
ALTER PUBLICATION supabase_realtime ADD TABLE public.table_bookings;
ALTER PUBLICATION supabase_realtime ADD TABLE public.dining_bookings;
