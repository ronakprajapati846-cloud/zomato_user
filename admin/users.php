<?php
require_once __DIR__ . '/php/admin_auth.php';
$adminName    = $_SESSION['admin_name']    ?? 'Admin';
$adminRole    = $_SESSION['admin_role']    ?? 'Administrator';
$adminAvatar  = $_SESSION['admin_avatar'] ?? '';
$adminInitial = strtoupper(substr($adminName, 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer CRM — Cravingo Admin</title>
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
    <a href="users.php"       class="nav-link active"><span class="nav-icon">👥</span><span class="nav-text">Customer CRM</span></a>
    <a href="restaurants.php" class="nav-link"><span class="nav-icon">🍴</span><span class="nav-text">Restaurants</span></a>
    <a href="riders.php"      class="nav-link"><span class="nav-icon">🏍️</span><span class="nav-text">Rider Fleet</span></a>
    <a href="profile.php"     class="nav-link"><span class="nav-icon">👤</span><span class="nav-text">Admin Profile</span></a>
  </nav>
  <div class="sidebar-footer">
    <a href="../user_side/cravingo-index.php" class="nav-link"><span class="nav-icon">🏠</span><span class="nav-text">Back to Site</span></a>
    <a href="php/logout.php" class="nav-link logout-link"><span class="nav-icon">🚪</span><span class="nav-text">Logout</span></a>
  </div>
</aside>

<header class="admin-header">
  <div class="header-left">
    <button class="hamburger" onclick="toggleSidebar()">☰</button>
    <h1 class="page-title">Customer CRM</h1>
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
    <div><h2>👥 Customer CRM</h2><p>Customer profiles, order histories &amp; lifetime value</p></div>
  </div>

  <div class="controls">
    <input class="search-input" type="text" id="searchInput" placeholder="🔍 Search by name, email, phone…" oninput="loadUsers()" />
  </div>

  <div class="section-card">
    <div style="overflow-x:auto;">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Sr.</th>
            <th>Customer</th>
            <th>Email</th>
            <th>Phone</th>
            <th>City</th>
            <th>Total Orders</th>
            <th>Total Spent</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody id="usersTableBody">
          <tr><td colspan="8"><div class="empty-state"><div class="es-icon">👥</div><p>Loading customers…</p></div></td></tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
const AVATAR_COLORS = ['#FF4057','#3B82F6','#8B5CF6','#10B981','#F59E0B','#EC4899','#06B6D4','#EF4444'];
function toggleSidebar() { document.getElementById('sidebar').classList.toggle('open'); }
function toggleDropdown() { document.getElementById('profileDropdown').classList.toggle('open'); }
document.addEventListener('click', function(e) {
  if (!e.target.closest('.header-profile')) document.getElementById('profileDropdown').classList.remove('open');
});

function loadUsers() {
  const search = document.getElementById('searchInput').value.trim();
  const url    = 'php/get_users.php' + (search ? '?search=' + encodeURIComponent(search) : '');
  const tbody  = document.getElementById('usersTableBody');

  fetch(url, { credentials: 'same-origin' })
    .then(r => r.json())
    .then(res => {
      if (!res.success || !res.data || res.data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8"><div class="empty-state"><div class="es-icon">👥</div><p>No customers found.</p></div></td></tr>';
        return;
      }
      tbody.innerHTML = res.data.map((u, i) => {
        const name    = ((u.first_name || '') + ' ' + (u.last_name || '')).trim() || '—';
        const initial = name[0].toUpperCase();
        const color   = AVATAR_COLORS[i % AVATAR_COLORS.length];
        const isActive= parseInt(u.is_active) !== 0;
        const spent   = parseFloat(u.total_spent || 0).toLocaleString('en-IN');
        const orders  = parseInt(u.total_orders || 0).toLocaleString();
        const regDate = u.created_at ? new Date(u.created_at).toLocaleDateString('en-IN') : '—';
        return `
          <tr>
            <td style="color:#64748B;font-size:13px;">${i + 1}</td>
            <td>
              <div style="display:flex;align-items:center;gap:10px;">
                <div class="row-avatar" style="background:${color};">${initial}</div>
                <div>
                  <div style="font-weight:700;">${name}</div>
                  <div style="font-size:12px;color:#64748B;">#CUST-${u.id}</div>
                </div>
              </div>
            </td>
            <td style="font-size:13px;">${u.email || '—'}</td>
            <td style="font-size:13px;">${u.phone || '—'}</td>
            <td>${u.city || '—'}</td>
            <td><strong>${orders}</strong></td>
            <td style="font-weight:700;color:#16A34A;">₹${spent}</td>
            <td><span class="badge ${isActive ? 'active' : 'inactive'}">${isActive ? 'Active' : 'Inactive'}</span></td>
          </tr>`;
      }).join('');
    })
    .catch(() => {
      tbody.innerHTML = '<tr><td colspan="8"><div class="empty-state"><div class="es-icon">⚠️</div><p>Could not load customers.</p></div></td></tr>';
    });
}
loadUsers();
</script>
</body>
</html>
