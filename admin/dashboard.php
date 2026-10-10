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
  <title>Dashboard — Cravingo Admin</title>
  <link rel="stylesheet" href="../zomato-common.css">
  <link rel="stylesheet" href="admin.css">
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="brand-logo">🍽️</div>
    <div>
      <div class="brand-name">Cravingo</div>
      <div class="brand-sub">Admin Control</div>
    </div>
  </div>
  <div class="sidebar-profile">
    <?php if ($adminAvatar): ?>
      <div class="admin-avatar"><img src="<?= htmlspecialchars($adminAvatar) ?>" class="admin-avatar-img" alt="Admin" /></div>
    <?php else: ?>
      <div class="admin-avatar"><?= $adminInitial ?></div>
    <?php endif; ?>
    <div class="admin-info">
      <div class="admin-name"><?= htmlspecialchars($adminName) ?></div>
      <div class="admin-role"><?= htmlspecialchars($adminRole) ?></div>
    </div>
  </div>
  <nav class="sidebar-nav">
    <a href="dashboard.php" class="nav-link active"><span class="nav-icon">📊</span><span class="nav-text">Dashboard</span></a>
    <a href="orders.php"    class="nav-link"><span class="nav-icon">🛵</span><span class="nav-text">Live Orders</span></a>
    <a href="users.php"     class="nav-link"><span class="nav-icon">👥</span><span class="nav-text">Customer CRM</span></a>
    <a href="restaurants.php" class="nav-link"><span class="nav-icon">🍴</span><span class="nav-text">Restaurants</span></a>
    <a href="riders.php"    class="nav-link"><span class="nav-icon">🏍️</span><span class="nav-text">Rider Fleet</span></a>
    <a href="profile.php"   class="nav-link"><span class="nav-icon">👤</span><span class="nav-text">Admin Profile</span></a>
  </nav>
  <div class="sidebar-footer">
    <a href="../user_side/cravingo-index.php" class="nav-link"><span class="nav-icon">🏠</span><span class="nav-text">Back to Site</span></a>
    <a href="php/logout.php" class="nav-link logout-link"><span class="nav-icon">🚪</span><span class="nav-text">Logout</span></a>
  </div>
</aside>

<!-- Header -->
<header class="admin-header">
  <div class="header-left">
    <button class="hamburger" id="hamburger" onclick="toggleSidebar()">☰</button>
    <h1 class="page-title">Dashboard</h1>
  </div>
  <div class="header-right">
    <div class="clock-chip" id="clock">—</div>
    <div class="notif-bell" title="Notifications">🔔</div>
    <div class="header-profile" onclick="toggleDropdown()">
      <?php if ($adminAvatar): ?>
        <div class="admin-avatar sm"><img src="<?= htmlspecialchars($adminAvatar) ?>" class="admin-avatar-img" alt="Admin" /></div>
      <?php else: ?>
        <div class="admin-avatar sm"><?= $adminInitial ?></div>
      <?php endif; ?>
      <span class="header-admin-name"><?= htmlspecialchars($adminName) ?></span>
      <span>▾</span>
      <div class="profile-dropdown" id="profileDropdown">
        <a href="profile.php">👤 My Profile</a>
        <a href="profile.php">✏️ Edit Profile</a>
        <a href="php/logout.php">🚪 Logout</a>
      </div>
    </div>
  </div>
</header>

<!-- Main Content -->
<div class="main-content">

  <!-- Stats Row 1 -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon red">🛵</div>
      <div><div class="stat-num" id="totalOrders">—</div><div class="stat-label">Total Orders</div></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon green">💰</div>
      <div><div class="stat-num" id="totalRevenue">—</div><div class="stat-label">Gross Revenue</div></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon blue">👥</div>
      <div><div class="stat-num" id="totalUsers">—</div><div class="stat-label">Customers</div></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon orange">🍴</div>
      <div><div class="stat-num" id="totalRestaurants">—</div><div class="stat-label">Restaurants</div></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon purple">🏍️</div>
      <div><div class="stat-num" id="totalRiders">—</div><div class="stat-label">Fleet Riders</div></div>
    </div>
  </div>

  <!-- Stats Row 2: order statuses -->
  <div class="stats-grid" style="grid-template-columns:repeat(auto-fit,minmax(160px,1fr));margin-bottom:28px;">
    <div class="stat-card">
      <div class="stat-icon orange">⏳</div>
      <div><div class="stat-num" id="statPending">—</div><div class="stat-label">Pending</div></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon green">✅</div>
      <div><div class="stat-num" id="statDelivered">—</div><div class="stat-label">Completed</div></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon red">❌</div>
      <div><div class="stat-num" id="statCancelled">—</div><div class="stat-label">Cancelled</div></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon blue">🍳</div>
      <div><div class="stat-num" id="statPreparing">—</div><div class="stat-label">Preparing</div></div>
    </div>
  </div>

  <!-- Recent Orders -->
  <div class="section-card">
    <div class="section-title">📋 Recent Orders</div>
    <div style="overflow-x:auto;">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Sr.</th>
            <th>Order Code</th>
            <th>Customer</th>
            <th>Restaurant</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Time</th>
          </tr>
        </thead>
        <tbody id="recentOrdersTable">
          <tr><td colspan="7"><div class="empty-state"><div class="es-icon">📋</div><p>Loading orders…</p></div></td></tr>
        </tbody>
      </table>
    </div>
  </div>

</div><!-- end main-content -->

<script>
function toggleSidebar() {
  document.getElementById('sidebar').classList.toggle('open');
}
function toggleDropdown() {
  document.getElementById('profileDropdown').classList.toggle('open');
}
document.addEventListener('click', function(e) {
  if (!e.target.closest('.header-profile')) {
    document.getElementById('profileDropdown').classList.remove('open');
  }
});
function updateClock() {
  document.getElementById('clock').textContent = new Date().toLocaleString('en-IN');
}
setInterval(updateClock, 1000);
updateClock();

async function loadStats() {
  try {
    const res  = await fetch('php/get_stats.php');
    const data = await res.json();
    if (data.success && data.data) {
      const d = data.data;
      document.getElementById('totalOrders').textContent      = (d.total_orders      ?? '—').toLocaleString();
      document.getElementById('totalRevenue').textContent     = d.total_revenue ? '₹' + parseFloat(d.total_revenue).toLocaleString('en-IN') : '—';
      document.getElementById('totalUsers').textContent       = (d.total_users       ?? '—').toLocaleString();
      document.getElementById('totalRestaurants').textContent = (d.total_restaurants ?? '—').toLocaleString();
      document.getElementById('totalRiders').textContent      = (d.total_riders      ?? '—').toLocaleString();

      const s = d.orders_by_status || {};
      document.getElementById('statPending').textContent   = (s.pending    ?? 0).toLocaleString();
      document.getElementById('statDelivered').textContent = (s.delivered  ?? 0).toLocaleString();
      document.getElementById('statCancelled').textContent = (s.cancelled  ?? 0).toLocaleString();
      document.getElementById('statPreparing').textContent = (s.preparing  ?? 0).toLocaleString();

      if (d.recent_orders && d.recent_orders.length) {
        const tbody = document.getElementById('recentOrdersTable');
        tbody.innerHTML = d.recent_orders.map((o, i) => `
          <tr>
            <td style="color:#64748B;font-size:13px;">${i + 1}</td>
            <td><strong>${o.order_code || '#—'}</strong></td>
            <td>${o.customer_name || '—'}</td>
            <td>${o.restaurant_name || '—'}</td>
            <td style="font-weight:700;color:#FF4057;">₹${parseFloat(o.total_amount || 0).toLocaleString('en-IN')}</td>
            <td><span class="badge ${(o.status||'').toLowerCase().replace(/ /g,'_')}">${(o.status||'').replace(/_/g,' ')}</span></td>
            <td style="color:#64748B;font-size:13px;">${o.placed_at ? new Date(o.placed_at).toLocaleTimeString('en-IN') : '—'}</td>
          </tr>
        `).join('');
      } else {
        document.getElementById('recentOrdersTable').innerHTML =
          '<tr><td colspan="7"><div class="empty-state"><div class="es-icon">📋</div><p>No recent orders found.</p></div></td></tr>';
      }
    }
  } catch(e) {
    document.getElementById('recentOrdersTable').innerHTML =
      '<tr><td colspan="7"><div class="empty-state"><div class="es-icon">⚠️</div><p>Could not load orders.</p></div></td></tr>';
  }
}
loadStats();
</script>
</body>
</html>
