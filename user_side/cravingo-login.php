<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Login — Cravingo Bite Rush</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        body {
            background-color: #f8fafc;
            color: #1c1c1c;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .zomato-header {
            background: #ffffff;
            border-bottom: 1px solid #e8e8e8;
            padding: 0 40px;
            height: 72px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .zomato-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .logo-badge {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #e23744, #ff5252);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #fff;
        }

        .logo-text .brand-name {
            font-size: 20px;
            font-weight: 900;
            color: #e23744;
            letter-spacing: -0.5px;
            display: block;
            line-height: 1;
        }

        .logo-text .brand-tag {
            font-size: 10px;
            font-weight: 700;
            color: #696969;
            letter-spacing: 2px;
            text-transform: uppercase;
            display: block;
            margin-top: 3px;
        }

        .header-link {
            color: #333333;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .auth-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px 20px;
        }

        .auth-card {
            background: #ffffff;
            border: 1px solid #e8e8e8;
            border-radius: 20px;
            padding: 45px 40px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .auth-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .auth-header h2 {
            font-size: 26px;
            font-weight: 900;
            color: #1c1c1c;
            margin-bottom: 6px;
        }

        .auth-header p {
            font-size: 14px;
            color: #696969;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #333;
        }

        .form-input {
            width: 100%;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 13px 16px;
            font-size: 14px;
            color: #1c1c1c;
            outline: none;
            transition: 0.2s;
        }

        .form-input:focus {
            border-color: #e23744;
            background: #ffffff;
            box-shadow: 0 0 10px rgba(226, 55, 68, 0.15);
        }

        .btn-auth-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #e23744, #ff5252);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            transition: 0.2s;
            box-shadow: 0 4px 16px rgba(226, 55, 68, 0.35);
            margin-top: 10px;
        }
        
        .btn-auth-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(226, 55, 68, 0.5);
        }

        .auth-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 14px;
            color: #696969;
        }
        
        .auth-footer a {
            color: #e23744;
            text-decoration: none;
            font-weight: 800;
        }
        
        .footer-modern {
            text-align: center;
            padding: 20px;
            color: #696969;
            font-size: 14px;
        }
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
            <p>Login to track food orders & table bookings</p>
        </div>

        <form id="loginForm">
            <div class="form-group">
                <label>Email</label>
                <input type="email" id="loginEmail" class="form-input" placeholder="e.g. rohit.sharma@gmail.com" required />
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" id="loginPassword" class="form-input" placeholder="Enter password" required />
            </div>

            <button type="submit" class="btn-auth-submit">Login to Cravingo →</button>
        </form>

        <div class="auth-footer">
            New to Cravingo? <a href="cravingo-signup.php">Create an Account</a>
        </div>
    </div>
</div>

<footer class="footer-modern">
    <div class="footer-bottom">
        © 2026 Cravingo Bite Rush Ltd. 🍽️ Safe & Secure Sign In.
    </div>
</footer>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-app.js";
    import { getAuth, signInWithEmailAndPassword } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-auth.js";

    const firebaseConfig = {
        apiKey: "AIzaSyAbUbJpFJ6rnyLqqnsmNcXFxk7AC0B1YRg",
        authDomain: "food-delivery-tracking-bbcd3.firebaseapp.com",
        databaseURL: "https://food-delivery-tracking-bbcd3-default-rtdb.asia-southeast1.firebasedatabase.app",
        projectId: "food-delivery-tracking-bbcd3",
        storageBucket: "food-delivery-tracking-bbcd3.firebasestorage.app",
        messagingSenderId: "650295728412",
        appId: "1:650295728412:web:62f087fb44e202f0c502d9",
        measurementId: "G-4WQHWE7XE1"
    };

    const app  = initializeApp(firebaseConfig);
    const auth = getAuth(app);

    // Agar already session active hai toh redirect karo
    fetch('../php/get_session_user.php', { credentials: 'include' })
        .then(r => r.json())
        .then(res => { if (res.success) window.location.href = 'cravingo-account.php'; })
        .catch(() => {});

    document.getElementById("loginForm").addEventListener("submit", async function(e) {
        e.preventDefault();

        const email    = document.getElementById("loginEmail").value.trim();
        const password = document.getElementById("loginPassword").value.trim();
        const btn      = document.querySelector('.btn-auth-submit');

        if (!email || !password) { alert("Please fill in both email and password!"); return; }

        btn.disabled    = true;
        btn.textContent = 'Logging in...';

        try {
            // Step 1: Firebase Auth verify
            await signInWithEmailAndPassword(auth, email, password);

            // Step 2: PHP session set karo (MySQL se user data + session)
            const res = await fetch('../php/login.php', {
                method:      'POST',
                credentials: 'include',
                headers:     { 'Content-Type': 'application/json' },
                body:        JSON.stringify({ email, password }),
            });
            const data = await res.json();

            if (data.success) {
                // Write user data to localStorage so checkout.php can pre-fill fields
                // (also works as a fallback when PHP session is unavailable)
                const currentUser = auth.currentUser;
                localStorage.setItem('zomatoLoggedIn', JSON.stringify({
                    uid   : currentUser ? currentUser.uid : '',
                    id    : data.user.id    || 0,
                    name  : data.user.name  || '',
                    email : data.user.email || '',
                    phone : data.user.phone || '',
                    address: data.user.address || '',
                    city  : data.user.city  || '',
                }));
                window.location.href = 'cravingo-account.php';
            } else {
                alert(data.message || 'Login failed');
                btn.disabled    = false;
                btn.textContent = 'Login to Cravingo →';
            }
        } catch (error) {
            const code = error.code;
            if (code === 'auth/invalid-credential' || code === 'auth/wrong-password' || code === 'auth/user-not-found') {
                alert("Invalid Email or Password! Please try again.");
            } else {
                alert("Login Error: " + error.message);
            }
            btn.disabled    = false;
            btn.textContent = 'Login to Cravingo →';
        }
    });
</script>

</body>
</html>