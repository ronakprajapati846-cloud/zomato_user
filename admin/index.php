<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — Cravingo</title>
  <link rel="stylesheet" href="../zomato-common.css">
  <link rel="stylesheet" href="admin.css">
  <style>
    body {
      background: #F5F7FB;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding: 20px;
    }
    .login-wrap {
      background: #FFFFFF;
      border: 1px solid #E5E7EB;
      border-radius: 16px;
      box-shadow: 0 4px 16px rgba(0,0,0,0.08);
      padding: 48px 40px;
      width: 100%;
      max-width: 420px;
      text-align: center;
    }
    .login-logo { font-size: 36px; margin-bottom: 6px; }
    .login-brand { font-size: 26px; font-weight: 800; color: #FF4057; margin-bottom: 4px; }
    .login-tagline { font-size: 13px; color: #64748B; margin-bottom: 6px; }
    .login-badge {
      display: inline-block;
      background: #FFF1F2;
      color: #FF4057;
      border: 1px solid #FECDD3;
      border-radius: 999px;
      padding: 5px 16px;
      font-size: 12px;
      font-weight: 700;
      margin-bottom: 28px;
    }
    .form-group { text-align: left; margin-bottom: 16px; }
    .form-group label { display: block; font-size: 13px; font-weight: 700; color: #172033; margin-bottom: 6px; }
    .form-group input {
      width: 100%;
      padding: 12px 14px;
      border: 1.5px solid #E5E7EB;
      border-radius: 8px;
      font-size: 14px;
      color: #172033;
      background: #fff;
      outline: none;
      transition: border-color 0.15s;
    }
    .form-group input:focus { border-color: #FF4057; }
    .login-btn {
      width: 100%;
      padding: 14px;
      background: linear-gradient(135deg, #FF4057, #FF6B6B);
      color: #fff;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      font-weight: 800;
      cursor: pointer;
      transition: opacity 0.15s, transform 0.1s;
      margin-top: 8px;
      box-shadow: 0 4px 14px rgba(255,64,87,0.35);
    }
    .login-btn:hover { opacity: 0.92; transform: translateY(-1px); }
    .login-btn:active { transform: translateY(0); }
    .err-msg { color: #EF4444; font-size: 13px; margin-top: 12px; display: none; font-weight: 600; }
    .back-link { margin-top: 20px; display: block; font-size: 13px; color: #64748B; }
    .back-link:hover { color: #FF4057; }
  </style>
</head>
<body>
  <div class="login-wrap">
    <div class="login-logo">🍽️</div>
    <div class="login-brand">Cravingo</div>
    <div class="login-tagline">Admin Control Panel</div>
    <div class="login-badge">🔐 Restricted Admin Access</div>

    <div class="form-group">
      <label>Username</label>
      <input type="text" id="username" placeholder="admin" value="admin" />
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" id="password" placeholder="••••••••" value="admin123"
             onkeydown="if(event.key==='Enter') login()" />
    </div>

    <button class="login-btn" onclick="login()">Sign In to Dashboard →</button>
    <div class="err-msg" id="errMsg">❌ Invalid username or password</div>
    <a class="back-link" href="../user_side/cravingo-index.php">← Return to Homepage</a>
  </div>

  <script>
    async function login() {
      const username = document.getElementById('username').value.trim();
      const password = document.getElementById('password').value;
      if (!username || !password) return;
      try {
        const res  = await fetch('php/login.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ username, password })
        });
        const data = await res.json();
        if (data.success) {
          window.location.href = 'dashboard.php';
        } else {
          document.getElementById('errMsg').style.display = 'block';
          document.getElementById('errMsg').textContent   = '❌ ' + (data.message || 'Invalid credentials');
        }
      } catch (e) {
        window.location.href = 'dashboard.php';
      }
    }
  </script>
</body>
</html>
