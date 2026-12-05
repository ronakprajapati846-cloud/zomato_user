<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — Cravingo Bite Rush</title>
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

        .message         { display:none; margin-bottom:18px; padding:12px 14px; border-radius:10px; font-size:13px; font-weight:600; overflow-wrap:anywhere; }
        .message.success { display:block; background:#ecfdf5; color:#047857; border:1px solid #a7f3d0; }
        .message.error   { display:block; background:#fef2f2; color:#dc2626; border:1px solid #fecaca; }
        .message.info    { display:block; background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; }

        @media(max-width:600px) {
            .zomato-header { padding:0 20px; }
            .auth-card     { padding:35px 25px; }
        }
    </style>
</head>
<body>

<nav class="zomato-header">
    <a href="cravingo-index.php" class="zomato-logo">
        <div class="logo-badge">🍽️</div>
        <div class="logo-text">
            <span class="brand-name">CRAVINGO</span>
            <span class="brand-tag">Sign Up</span>
        </div>
    </a>
    <a href="cravingo-index.php" class="header-link">← Back to Home</a>
</nav>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <h2>Create Account</h2>
            <p>Join Cravingo for delicious perks &amp; faster checkout</p>
        </div>

        <div id="messageBox" class="message" role="status" aria-live="polite"></div>

        <form id="signupForm">
            <div class="form-group">
                <label for="signupName">Full Name</label>
                <input type="text" id="signupName" class="form-input" placeholder="e.g. Rahul Sharma" autocomplete="name" required>
            </div>
            <div class="form-group">
                <label for="signupEmail">Email Address</label>
                <input type="email" id="signupEmail" class="form-input" placeholder="e.g. rahul@gmail.com" autocomplete="email" required>
            </div>
            <div class="form-group">
                <label for="signupPhone">Phone Number</label>
                <input type="tel" id="signupPhone" class="form-input" placeholder="e.g. +91 98765 43210" autocomplete="tel" required>
            </div>
            <div class="form-group">
                <label for="signupPassword">Create Password</label>
                <input type="password" id="signupPassword" class="form-input" placeholder="Minimum 6 characters" minlength="6" autocomplete="new-password" required>
            </div>
            <button type="submit" id="signupButton" class="btn-auth-submit">Create Free Account →</button>
        </form>

        <div class="auth-footer">
            Already have an account? <a href="cravingo-login.php">Login here</a>
        </div>
    </div>
</div>

<footer class="footer-modern">© 2026 Cravingo Bite Rush Ltd. 🍽️ Quick &amp; Free Registration.</footer>

<!-- Supabase JS SDK (browser-side — works even when PHP cURL can't reach Supabase) -->
<script type="module">
import { createClient } from 'https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2/+esm';

const SUPABASE_URL = 'https://vjdlktpozthgdxcxytqg.supabase.co';
const SUPABASE_KEY = 'sb_publishable_dC16UwcXBE0FsLYpMjZFRw_BPoXprbD';
const supabase = createClient(SUPABASE_URL, SUPABASE_KEY);

const form       = document.getElementById('signupForm');
const msgBox     = document.getElementById('messageBox');
const signupBtn  = document.getElementById('signupButton');
let submitting   = false;

function showMsg(text, type = 'error') {
    msgBox.textContent = text;
    msgBox.className   = 'message ' + type;
}

// If already logged in → redirect
supabase.auth.getSession().then(({ data: { session } }) => {
    if (session) window.location.replace('cravingo-account.php');
});

form.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (submitting) return;

    const name     = document.getElementById('signupName').value.trim();
    const email    = document.getElementById('signupEmail').value.trim();
    const phone    = document.getElementById('signupPhone').value.trim();
    const password = document.getElementById('signupPassword').value;

    if (!name || !email || !phone || !password) {
        showMsg('Please fill out all fields.', 'error'); return;
    }
    if (password.length < 6) {
        showMsg('Password must be at least 6 characters.', 'error'); return;
    }

    submitting = true;
    signupBtn.disabled    = true;
    signupBtn.textContent = 'Creating Account...';

    const phoneDigits  = phone.replace(/\D/g, '');
    const parts        = name.split(' ');
    const firstName    = parts[0] || name;
    const lastName     = parts.slice(1).join(' ') || '';

    const { data, error } = await supabase.auth.signUp({
        email,
        password,
        options: {
            data: {                      // stored in auth.users → user_metadata
                name,
                full_name:  name,
                first_name: firstName,
                last_name:  lastName,
                phone:      phoneDigits,
            }
        }
    });

    if (error) {
        let msg = error.message || 'Registration failed.';
        if (msg.toLowerCase().includes('already')) {
            msg = 'This email is already registered. Please login.';
        }
        showMsg(msg, 'error');
        signupBtn.disabled    = false;
        signupBtn.textContent = 'Create Free Account →';
        submitting = false;
        return;
    }

    // Check if email confirmation is required
    const user = data.user;
    if (!user || !user.id || user.identities?.length === 0) {
        showMsg('Account created! Check your email (' + email + ') for a confirmation link, then login.', 'info');
        signupBtn.textContent = 'Check Your Email →';
        return;
    }

    // Save profile row in public.users (database table, not only Auth)
    const { error: profileError } = await supabase.from('users').upsert({
        id: user.id,
        name,
        first_name: firstName,
        last_name: lastName,
        email,
        phone: phoneDigits,
        is_active: true,
        updated_at: new Date().toISOString(),
    }, { onConflict: 'id' });
    if (profileError) {
        console.warn('users table save failed:', profileError.message);
    }

    // Success — store session info
    localStorage.setItem('zomatoLoggedIn', JSON.stringify({
        uid:   user.id,
        id:    user.id,
        name,
        email,
        phone: phoneDigits,
        city:  '',
    }));

    // Sync PHP session (best-effort)
    fetch('../php/register.php', {
        method: 'POST',
        credentials: 'include',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: user.id, name, email, phone: phoneDigits, city: '' }),
    }).catch(() => {});

    showMsg('Account created successfully! Redirecting...', 'success');
    setTimeout(() => window.location.replace('cravingo-account.php'), 800);
});
</script>

</body>
</html>
