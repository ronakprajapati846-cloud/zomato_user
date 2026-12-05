-- ============================================================
-- CRAVINGO - Dedicated Admin & Restaurant Login Tables
-- Run in Supabase SQL Editor: SQL Editor -> New Query -> Run
-- ============================================================

-- 1. Create admin_login Table
CREATE TABLE IF NOT EXISTS public.admin_login (
    id TEXT PRIMARY KEY,
    username TEXT NOT NULL,
    admin_name TEXT NOT NULL,
    role TEXT DEFAULT 'Administrator',
    ip_address TEXT,
    user_agent TEXT,
    status TEXT DEFAULT 'success',
    logged_in_at TIMESTAMPTZ DEFAULT NOW(),
    created_at TIMESTAMPTZ DEFAULT NOW()
);

-- Enable RLS & Allow Access on admin_login
ALTER TABLE public.admin_login ENABLE ROW LEVEL SECURITY;
DROP POLICY IF EXISTS "Allow all on admin_login" ON public.admin_login;
CREATE POLICY "Allow all on admin_login" ON public.admin_login FOR ALL USING (true) WITH CHECK (true);


-- 2. Create restaurant_login Table
CREATE TABLE IF NOT EXISTS public.restaurant_login (
    id TEXT PRIMARY KEY,
    restaurant_id TEXT,
    restaurant_name TEXT NOT NULL,
    owner_name TEXT,
    email TEXT NOT NULL,
    phone TEXT,
    ip_address TEXT,
    status TEXT DEFAULT 'success',
    logged_in_at TIMESTAMPTZ DEFAULT NOW(),
    created_at TIMESTAMPTZ DEFAULT NOW()
);

-- Enable RLS & Allow Access on restaurant_login
ALTER TABLE public.restaurant_login ENABLE ROW LEVEL SECURITY;
DROP POLICY IF EXISTS "Allow all on restaurant_login" ON public.restaurant_login;
CREATE POLICY "Allow all on restaurant_login" ON public.restaurant_login FOR ALL USING (true) WITH CHECK (true);

