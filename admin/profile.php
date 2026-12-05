<?php
require_once __DIR__ . '/php/admin_auth.php';
$profile      = getAdminProfile();
$adminName    = $_SESSION['admin_name']   ?? $profile['name'];
$adminRole    = $_SESSION['admin_role']   ?? $profile['role'];
$adminAvatar  = getAdminAvatarUrl();
$adminInitial = strtoupper(substr($adminName, 0, 1));
$adminEmail   = $_SESSION['admin_email']  ?? $profile['email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Profile — Cravingo Admin</title>
  <link rel="stylesheet" href="../zomato-common.css">
  <link rel="stylesheet" href="admin.css">
</head>
<body>

<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="brand-logo">🍽️</div>
    <div><div class="brand-name">Cravingo</div><div class="brand-sub">Admin Control</div></div>
  </div>
  <div class="sidebar-profile">
    <?php if ($adminAvatar): ?>
      <div class="admin-avatar"><img src="<?= htmlspecialchars($adminAvatar) ?>" class="admin-avatar-img" alt="" /></div>
    <?php else: ?>
      <div class="admin-avatar"><?= $adminInitial ?></div>
    <?php endif; ?>
    <div class="admin-info">
      <div class="admin-name"><?= htmlspecialchars($adminName) ?></div>
      <div class="admin-role"><?= htmlspecialchars($adminRole) ?></div>
    </div>
  </div>
  <nav class="sidebar-nav">
    <a href="dashboard.php"   class="nav-link"><span class="nav-icon">📊</span><span class="nav-text">Dashboard</span></a>
    <a href="orders.php"      class="nav-link"><span class="nav-icon">🛵</span><span class="nav-text">Live Orders</span></a>
    <a href="bookings.php"    class="nav-link"><span class="nav-icon">🪑</span><span class="nav-text">Table Bookings</span></a>
    <a href="users.php"       class="nav-link"><span class="nav-icon">👥</span><span class="nav-text">Customer CRM</span></a>
    <a href="restaurants.php" class="nav-link"><span class="nav-icon">🍴</span><span class="nav-text">Restaurants</span></a>
    <a href="riders.php"      class="nav-link"><span class="nav-icon">🏍️</span><span class="nav-text">Rider Fleet</span></a>
    <a href="profile.php"     class="nav-link active"><span class="nav-icon">👤</span><span class="nav-text">Admin Profile</span></a>
  </nav>
  <div class="sidebar-footer">
    <a href="../user_side/cravingo-index.php" class="nav-link"><span class="nav-icon">🏠</span><span class="nav-text">Back to Site</span></a>
    <a href="php/logout.php" class="nav-link logout-link"><span class="nav-icon">🚪</span><span class="nav-text">Logout</span></a>
  </div>
</aside>

<header class="admin-header">
  <div class="header-left">
    <button class="hamburger" onclick="toggleSidebar()">☰</button>
    <h1 class="page-title">Admin Profile</h1>
  </div>
  <div class="header-right">
    <div class="notif-bell">🔔</div>
    <div class="header-profile" onclick="toggleDropdown()">
      <?php if ($adminAvatar): ?>
        <div class="admin-avatar sm"><img src="<?= htmlspecialchars($adminAvatar) ?>" class="admin-avatar-img" alt="" /></div>
      <?php else: ?>
        <div class="admin-avatar sm"><?= $adminInitial ?></div>
      <?php endif; ?>
      <span class="header-admin-name"><?= htmlspecialchars($adminName) ?></span>
      <span>▾</span>
      <div class="profile-dropdown" id="profileDropdown">
        <a href="profile.php">👤 My Profile</a>
        <a href="php/logout.php">🚪 Logout</a>
      </div>
    </div>
  </div>
</header>

<div class="main-content">
  <div class="page-header">
    <div><h2>👤 Admin Profile</h2><p>Manage your account details and profile photo</p></div>
  </div>

  <div class="profile-card">
    <div class="profile-photo-wrap">
      <div class="profile-photo" id="profilePhotoDisplay">
        <?php if ($adminAvatar): ?>
          <img src="<?= htmlspecialchars($adminAvatar) ?>" alt="Profile" id="photoPreview" />
        <?php else: ?>
          <span id="photoInitial"><?= $adminInitial ?></span>
        <?php endif; ?>
      </div>
      <div>
        <div style="font-size:16px;font-weight:700;color:#172033;margin-bottom:4px;"><?= htmlspecialchars($adminName) ?></div>
        <div style="font-size:13px;color:#64748B;margin-bottom:12px;"><?= htmlspecialchars($adminRole) ?></div>
        <label class="btn-outline" style="cursor:pointer;display:inline-block;padding:8px 16px;">
          📷 Change Photo
          <input type="file" id="photoInput" accept="image/jpeg,image/png,image/gif" style="display:none;" onchange="previewPhoto(event)" />
        </label>
        <div style="font-size:11px;color:#64748B;margin-top:6px;">JPG, PNG or GIF — max 2 MB</div>
      </div>
    </div>

    <form id="profileForm">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" id="fieldName" name="name" value="<?= htmlspecialchars($adminName) ?>" placeholder="Your full name" required />
      </div>
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" id="fieldEmail" name="email" value="<?= htmlspecialchars($adminEmail) ?>" placeholder="admin@cravingo.com" />
      </div>
      <div class="form-group">
        <label>Role</label>
        <input type="text" value="<?= htmlspecialchars($adminRole) ?>" readonly />
      </div>
      <button type="button" class="btn-primary" onclick="saveProfile()">💾 Save Changes</button>
    </form>
  </div>
</div>

<div id="toast"></div>

<script>
function toggleSidebar() { document.getElementById('sidebar').classList.toggle('open'); }
function toggleDropdown() { document.getElementById('profileDropdown').classList.toggle('open'); }
document.addEventListener('click', function(e) {
  if (!e.target.closest('.header-profile')) document.getElementById('profileDropdown').classList.remove('open');
});

function previewPhoto(event) {
  const file = event.target.files[0];
  if (!file) return;
  if (file.size > 5 * 1024 * 1024) {
    showToast('File too large. Max 5 MB allowed.', true);
    event.target.value = '';
    return;
  }
  const allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
  if (!allowed.includes(file.type)) {
    showToast('Only JPG, PNG, GIF, or WEBP files are allowed.', true);
    event.target.value = '';
    return;
  }
  const reader = new FileReader();
  reader.onload = function(e) {
    const display = document.getElementById('profilePhotoDisplay');
    display.innerHTML = `<img src="${e.target.result}" alt="Preview" style="width:100%;height:100%;object-fit:cover;border-radius:50%;" />`;
  };
  reader.readAsDataURL(file);
}

async function saveProfile() {
  const name  = document.getElementById('fieldName').value.trim();
  const email = document.getElementById('fieldEmail').value.trim();
  const photo = document.getElementById('photoInput').files[0];

  if (!name) { showToast('Name cannot be empty.', true); return; }
  if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { showToast('Please enter a valid email address.', true); return; }

  const formData = new FormData();
  formData.append('name', name);
  formData.append('email', email);
  if (photo) formData.append('profile_photo', photo);

  try {
    const res  = await fetch('php/update_profile.php', { method: 'POST', body: formData, credentials: 'same-origin' });
    const data = await res.json();
    if (data.success) {
      showToast('✅ Profile saved successfully!');
      // Update header and sidebar with new name
      document.querySelectorAll('#headerName, #sidebarName, .header-admin-name').forEach(el => el && (el.textContent = name));
      
      // Update avatars in sidebar and header immediately
      if (data.avatar) {
        document.querySelectorAll('.sidebar-profile .admin-avatar, .header-profile .admin-avatar').forEach(el => {
          el.innerHTML = `<img src="${data.avatar}" class="admin-avatar-img" alt="Admin" />`;
        });
        const display = document.getElementById('profilePhotoDisplay');
        if (display) {
          display.innerHTML = `<img src="${data.avatar}" alt="Profile" id="photoPreview" style="width:100%;height:100%;object-fit:cover;border-radius:50%;" />`;
        }
        // clear input after success
        document.getElementById('photoInput').value = '';
      }
    } else {
      showToast(data.message || 'Could not save profile.', true);
    }
  } catch(e) {
    showToast('Network error. Please try again.', true);
  }
}

function showToast(msg, isError) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.className   = isError ? 'error' : '';
  t.style.display = 'block';
  setTimeout(() => { t.style.display = 'none'; }, 3500);
}
</script>
</body>
</html>
