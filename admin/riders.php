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
  <title>Rider Fleet — Cravingo Admin</title>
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
    <a href="users.php"       class="nav-link"><span class="nav-icon">👥</span><span class="nav-text">Customer CRM</span></a>
    <a href="restaurants.php" class="nav-link"><span class="nav-icon">🍴</span><span class="nav-text">Restaurants</span></a>
    <a href="riders.php"      class="nav-link active"><span class="nav-icon">🏍️</span><span class="nav-text">Rider Fleet</span></a>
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
    <h1 class="page-title">Rider Fleet</h1>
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
    <div><h2>🏍️ Rider Fleet</h2><p>Real-time rider duty status, trips &amp; vehicle details</p></div>
  </div>

  <div class="controls">
    <input class="search-input" type="text" id="searchInput" placeholder="🔍 Search by name, phone, vehicle…" oninput="loadRiders()" />
  </div>

  <div class="section-card">
    <div style="overflow-x:auto;">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Sr.</th>
            <th>Rider</th>
            <th>Contact</th>
            <th>City / Zone</th>
            <th>Vehicle</th>
            <th>Completed Trips</th>
            <th>Total Earnings</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody id="ridersTableBody">
          <tr><td colspan="8"><div class="empty-state"><div class="es-icon">🏍️</div><p>Loading riders…</p></div></td></tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
const RIDER_COLORS = ['#3B82F6','#8B5CF6','#10B981','#F59E0B','#EF4444','#EC4899'];
function toggleSidebar() { document.getElementById('sidebar').classList.toggle('open'); }
function toggleDropdown() { document.getElementById('profileDropdown').classList.toggle('open'); }
document.addEventListener('click', function(e) {
  if (!e.target.closest('.header-profile')) document.getElementById('profileDropdown').classList.remove('open');
});

function loadRiders() {
  const search = document.getElementById('searchInput').value.trim();
  const url    = 'php/get_riders.php' + (search ? '?search=' + encodeURIComponent(search) : '');
  const tbody  = document.getElementById('ridersTableBody');

  fetch(url, { credentials: 'same-origin' })
    .then(r => r.json())
    .then(res => {
      if (!res.success || !res.data || res.data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8"><div class="empty-state"><div class="es-icon">🏍️</div><p>No riders registered yet.</p></div></td></tr>';
        return;
      }
      tbody.innerHTML = res.data.map((r, i) => {
        const name      = ((r.first_name || '') + ' ' + (r.last_name || '')).trim() || '—';
        const initial   = (r.first_name || 'R')[0].toUpperCase();
        const color     = RIDER_COLORS[i % RIDER_COLORS.length];
        const trips     = parseInt(r.completed_deliveries || 0).toLocaleString();
        const earnings  = parseFloat(r.total_earnings || 0).toLocaleString('en-IN');
        const city      = r.city || '—';
        const vehicle   = r.vehicle_type || r.vehicle || '—';
        const vehicleNo = r.vehicle_number || r.vehicle_no || '—';
        const isActive  = parseInt(r.is_active) === 1;
        const phone     = r.phone || '—';
        const email     = r.email || '—';
        return `
          <tr>
            <td style="color:#64748B;font-size:13px;">${i + 1}</td>
            <td>
              <div style="display:flex;align-items:center;gap:10px;">
                <div class="row-avatar" style="background:${color};">${initial}</div>
                <div>
                  <div style="font-weight:700;">${name}</div>
                  <div style="font-size:12px;color:#64748B;">#RIDER-${r.id}</div>
                </div>
              </div>
            </td>
            <td>
              <div style="font-size:13px;">${phone}</div>
              <div style="font-size:12px;color:#64748B;">${email}</div>
            </td>
            <td>${city}</td>
            <td>
              <div>${vehicle}</div>
              <div style="font-size:12px;color:#64748B;">${vehicleNo}</div>
            </td>
            <td><strong>${trips}</strong></td>
            <td style="font-weight:700;color:#16A34A;">₹${earnings}</td>
            <td><span class="badge ${isActive ? 'active' : 'inactive'}">${isActive ? 'Active' : 'Inactive'}</span></td>
          </tr>`;
      }).join('');
    })
    .catch(() => {
      tbody.innerHTML = '<tr><td colspan="8"><div class="empty-state"><div class="es-icon">⚠️</div><p>Could not load riders. Check DB connection.</p></div></td></tr>';
    });
}
loadRiders();
</script>
</body>
</html>
