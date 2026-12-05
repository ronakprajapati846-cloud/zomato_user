<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Login — Cravingo Bite Rush</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Plus Jakarta Sans',system-ui,-apple-system,sans-serif; }
        body { background:#f8fafc; color:#1c1c1c; display:flex; flex-direction:column; min-height:100vh; }

        .zomato-header { background:#fff; border-bottom:1px solid #e8e8e8; padding:0 40px; height:72px; display:flex; justify-content:space-between; align-items:center; }
        .zomato-logo   { display:flex; align-items:center; gap:10px; text-decoration:none; }
        .logo-badge    { width:40px; height:40px; background:linear-gradient(135deg,#e23744,#ff5252); border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:20px; color:#fff; }
        .logo-text .brand-name { font-size:20px; font-weight:900; color:#e23744; letter-spacing:-.5px; display:block; line-height:1; }
        .logo-text .brand-tag  { font-size:10px; font-weight:700; color:#696969; letter-spacing:2px; text-transform:uppercase; display:block; margin-top:3px; }
        .header-link { color:#333; text-decoration:none; font-size:14px; font-weight:600; }

        .auth-wrapper { flex:1; display:flex; align-items:center; justify-content:center; padding:50px 20px; }
        .auth-card    { background:#fff; border:1px solid #e8e8e8; border-radius:20px; padding:45px 40px; width:100%; max-width:440px; box-shadow:0 10px 30px rgba(0,0,0,.08); }
        .auth-header  { text-align:center; margin-bottom:30px; }
        .auth-header h2 { font-size:26px; font-weight:900; color:#1c1c1c; margin-bottom:6px; }
        .auth-header p  { font-size:14px; color:#696969; }

        .form-group       { margin-bottom:20px; }
        .form-group label { display:block; font-size:13px; font-weight:700; margin-bottom:8px; color:#333; }
        .form-input       { width:100%; background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:10px; padding:13px 16px; font-size:14px; color:#1c1c1c; outline:none; transition:.2s; }
        .form-input:focus { border-color:#e23744; background:#fff; box-shadow:0 0 10px rgba(226,55,68,.15); }

        .btn-auth-submit          { width:100%; padding:14px; background:linear-gradient(135deg,#e23744,#ff5252); color:#fff; border:none; border-radius:12px; font-size:16px; font-weight:800; cursor:pointer; transition:.2s; box-shadow:0 4px 16px rgba(226,55,68,.35); margin-top:10px; }
        .btn-auth-submit:hover    { transform:translateY(-2px); box-shadow:0 8px 24px rgba(226,55,68,.5); }
        .btn-auth-submit:disabled { opacity:.7; cursor:not-allowed; transform:none; }

        .auth-footer   { text-align:center; margin-top:24px; font-size:14px; color:#696969; }
        .auth-footer a { color:#e23744; text-decoration:none; font-weight:800; }
        .footer-modern { text-align:center; padding:20px; color:#696969; font-size:14px; }

        .msg-box       { display:none; margin-bottom:18px; padding:12px 14px; border-radius:10px; font-size:13px; font-weight:600; }
        .msg-box.error { display:block; background:#fef2f2; color:#dc2626; border:1px solid #fecaca; }
        .msg-box.info  { display:block; background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; }

        @media(max-width:600px) { .zomato-header { padding:0 20px; } .auth-card { padding:35px 25px; } }
    </style>
</head>
<body>

<nav class="zomato-header">
    <a href="cravingo-index.php" class="zomato-logo">
        <div class="logo-badge">🍽️</div>
        <div class="logo-text">
            <span class="brand-name">CRAVINGO</span>
            <span class="brand-tag">Login</span>
        </div>
    </a>
    <a href="cravingo-index.php" class="header-link">← Back to Home</a>
</nav>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <h2>Welcome Back</h2>
            <p>Login to track food orders &amp; table bookings</p>
        </div>

        <div id="msgBox" class="msg-box"></div>

        <form id="loginForm">
            <div class="form-group">
                <label>Email</label>
                <input type="email" id="loginEmail" class="form-input" placeholder="e.g. rohit.sharma@gmail.com" required autocomplete="email">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" id="loginPassword" class="form-input" placeholder="Enter password" required autocomplete="current-password">
            </div>
            <button type="submit" id="loginBtn" class="btn-auth-submit">Login to Cravingo →</button>
        </form>

        <div class="auth-footer">
            New to Cravingo? <a href="cravingo-signup.php">Create an Account</a>
        </div>
    </div>
</div>

<footer class="footer-modern">© 2026 Cravingo Bite Rush Ltd. 🍽️ Safe &amp; Secure Sign In.</footer>

<!-- Supabase JS SDK (browser-side — bypasses PHP cURL entirely) -->
<script type="module">
import { createClient } from 'https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2/+esm';

const SUPABASE_URL = 'https://vjdlktpozthgdxcxytqg.supabase.co';
const SUPABASE_KEY = 'sb_publishable_dC16UwcXBE0FsLYpMjZFRw_BPoXprbD';
const supabase = createClient(SUPABASE_URL, SUPABASE_KEY);

const msgBox   = document.getElementById('msgBox');
const loginBtn = document.getElementById('loginBtn');

function showErr(text) {
    msgBox.textContent = text;
    msgBox.className   = 'msg-box error';
}

// Already logged in? Redirect
supabase.auth.getSession().then(({ data: { session } }) => {
    if (session) window.location.replace('cravingo-account.php');
});

// Also check localStorage fallback
try {
    const ls = JSON.parse(localStorage.getItem('zomatoLoggedIn') || 'null');
    if (ls && ls.uid) window.location.replace('cravingo-account.php');
} catch (_) {}

document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();

    const email    = document.getElementById('loginEmail').value.trim();
    const password = document.getElementById('loginPassword').value;

    if (!email || !password) { showErr('Please fill in both fields.'); return; }

    loginBtn.disabled    = true;
    loginBtn.textContent = 'Logging in...';
    msgBox.className     = 'msg-box';   // hide previous message

    const { data, error } = await supabase.auth.signInWithPassword({ email, password });

    if (error) {
        let msg = error.message || 'Login failed.';
        if (msg.toLowerCase().includes('invalid') || msg.toLowerCase().includes('credentials')) {
            msg = 'Invalid email or password. Please try again.';
        } else if (msg.toLowerCase().includes('confirm')) {
            msg = 'Please confirm your email first. Check your inbox.';
        }
        showErr(msg);
        loginBtn.disabled    = false;
        loginBtn.textContent = 'Login to Cravingo →';
        return;
    }

    const user = data.user;
    const meta = user.user_metadata || {};

    let name = (meta.first_name || '') + ' ' + (meta.last_name || '');
    name = name.trim() || meta.name || meta.full_name || '';
    if (!name) {
        name = email.split('@')[0].replace(/[._-]/g, ' ');
        name = name.charAt(0).toUpperCase() + name.slice(1);
    }

    const phoneDigits = String(meta.phone || '').replace(/\D/g, '');

    // Keep public.users in sync with Auth
    await supabase.from('users').upsert({
        id: user.id,
        name,
        first_name: meta.first_name || name.split(' ')[0] || '',
        last_name: meta.last_name || '',
        email: user.email,
        phone: phoneDigits,
        city: meta.city || '',
        is_active: true,
        updated_at: new Date().toISOString(),
    }, { onConflict: 'id' }).then(({ error }) => {
        if (error) console.warn('users table save failed:', error.message);
    });

    // Save to localStorage so other pages (checkout, account) can read it
    localStorage.setItem('zomatoLoggedIn', JSON.stringify({
        uid:   user.id,
        id:    user.id,
        name,
        email: user.email,
        phone: phoneDigits,
        city:  meta.city  || '',
    }));

    // Sync PHP session (best-effort — login still works without this)
    fetch('../php/get_session_user.php', {
        method: 'POST',
        credentials: 'include',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: user.id, name, email: user.email, phone: meta.phone || '', city: meta.city || '' }),
    }).catch(() => {});

    window.location.replace('cravingo-account.php');
});
</script>

</body>
</html>
