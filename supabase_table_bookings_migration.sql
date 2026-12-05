-- ============================================================
-- CRAVINGO - Restaurant Table Booking Approval & Rejection System
-- Supabase PostgreSQL Migration Script (Direct Account Display)
-- ============================================================

-- 1. Ensure table_bookings table exists and has all required columns
CREATE TABLE IF NOT EXISTS public.table_bookings (
    id TEXT PRIMARY KEY,
    booking_id TEXT UNIQUE NOT NULL,
    booking_type TEXT DEFAULT 'hotel',
    restaurant_name TEXT NOT NULL,
    restaurant_id TEXT,
    user_id UUID REFERENCES auth.users(id) ON DELETE SET NULL,
    customer_name TEXT NOT NULL,
    customer_phone TEXT NOT NULL,
    customer_email TEXT,
    booking_date DATE NOT NULL,
    booking_time TEXT NOT NULL,
    guests TEXT DEFAULT '2 Guests',
    guest_count INT DEFAULT 2,
    table_type TEXT,
    seats TEXT,
    special_requests TEXT,
    status TEXT NOT NULL DEFAULT 'pending' CHECK (status IN ('pending', 'confirmed', 'rejected', 'cancelled')),
    rejection_reason TEXT,
    rejected_at TIMESTAMPTZ,
    confirmed_at TIMESTAMPTZ,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 2. Alter existing table_bookings table if it was created previously with fewer columns
DO $$
BEGIN
    IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_schema = 'public' AND table_name = 'table_bookings' AND column_name = 'status') THEN
        ALTER TABLE public.table_bookings ADD COLUMN status TEXT NOT NULL DEFAULT 'pending' CHECK (status IN ('pending', 'confirmed', 'rejected', 'cancelled'));
    END IF;

    IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_schema = 'public' AND table_name = 'table_bookings' AND column_name = 'rejection_reason') THEN
        ALTER TABLE public.table_bookings ADD COLUMN rejection_reason TEXT;
    END IF;

    IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_schema = 'public' AND table_name = 'table_bookings' AND column_name = 'rejected_at') THEN
        ALTER TABLE public.table_bookings ADD COLUMN rejected_at TIMESTAMPTZ;
    END IF;

    IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_schema = 'public' AND table_name = 'table_bookings' AND column_name = 'confirmed_at') THEN
        ALTER TABLE public.table_bookings ADD COLUMN confirmed_at TIMESTAMPTZ;
    END IF;

    IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_schema = 'public' AND table_name = 'table_bookings' AND column_name = 'special_requests') THEN
        ALTER TABLE public.table_bookings ADD COLUMN special_requests TEXT;
    END IF;

    IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_schema = 'public' AND table_name = 'table_bookings' AND column_name = 'updated_at') THEN
        ALTER TABLE public.table_bookings ADD COLUMN updated_at TIMESTAMPTZ DEFAULT NOW();
    END IF;
END $$;

-- 3. Create Performance Indexes
CREATE INDEX IF NOT EXISTS idx_table_bookings_restaurant_slot 
    ON public.table_bookings (restaurant_name, booking_date, booking_time);

CREATE INDEX IF NOT EXISTS idx_table_bookings_user 
    ON public.table_bookings (user_id);

CREATE INDEX IF NOT EXISTS idx_table_bookings_status 
    ON public.table_bookings (status);

-- 4. Trigger to auto-update updated_at timestamp
CREATE OR REPLACE FUNCTION public.handle_updated_at()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = NOW();
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS trg_table_bookings_updated_at ON public.table_bookings;
CREATE TRIGGER trg_table_bookings_updated_at
    BEFORE UPDATE ON public.table_bookings
    FOR EACH ROW
    EXECUTE FUNCTION public.handle_updated_at();

-- 5. Enable Row Level Security (RLS)
ALTER TABLE public.table_bookings ENABLE ROW LEVEL SECURITY;

-- 6. RLS Policies for table_bookings

-- Customer can read their own bookings
DROP POLICY IF EXISTS "Users can view own bookings" ON public.table_bookings;
CREATE POLICY "Users can view own bookings"
    ON public.table_bookings
    FOR SELECT
    USING (
        auth.uid()::text = user_id::text 
        OR auth.role() = 'service_role'
        OR auth.role() = 'anon'
    );

-- Customer can create bookings for themselves
DROP POLICY IF EXISTS "Users can create own bookings" ON public.table_bookings;
CREATE POLICY "Users can create own bookings"
    ON public.table_bookings
    FOR INSERT
    WITH CHECK (
        auth.uid()::text = user_id::text 
        OR auth.role() = 'service_role' 
        OR auth.role() = 'anon'
    );

-- Customer and backend can update bookings (e.g. status changes, confirmation, rejection, cancellation)
DROP POLICY IF EXISTS "Allow update table bookings" ON public.table_bookings;
CREATE POLICY "Allow update table bookings"
    ON public.table_bookings
    FOR UPDATE
    USING (
        (auth.uid()::text = user_id::text AND status = 'pending')
        OR auth.role() = 'service_role'
        OR auth.role() = 'anon'
    )
    WITH CHECK (
        status IN ('pending', 'confirmed', 'rejected', 'cancelled')
        OR auth.role() = 'service_role'
        OR auth.role() = 'anon'
    );

-- Allow delete for cleanup / reset
DROP POLICY IF EXISTS "Allow delete table bookings" ON public.table_bookings;
CREATE POLICY "Allow delete table bookings"
    ON public.table_bookings
    FOR DELETE
    USING (
        auth.role() = 'service_role'
        OR auth.role() = 'anon'
    );

-- Service Role Policy (full unrestricted backend access)
DROP POLICY IF EXISTS "Service role full access on bookings" ON public.table_bookings;
CREATE POLICY "Service role full access on bookings"
    ON public.table_bookings
    FOR ALL
    USING (auth.role() = 'service_role')
    WITH CHECK (auth.role() = 'service_role');
