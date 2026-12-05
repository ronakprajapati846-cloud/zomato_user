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
  <title>Live Orders — Cravingo Admin</title>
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
    <a href="orders.php"      class="nav-link active"><span class="nav-icon">🛵</span><span class="nav-text">Live Orders</span></a>
    <a href="bookings.php"    class="nav-link"><span class="nav-icon">🪑</span><span class="nav-text">Table Bookings</span></a>
    <a href="users.php"       class="nav-link"><span class="nav-icon">👥</span><span class="nav-text">Customer CRM</span></a>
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
    <h1 class="page-title">Live Orders</h1>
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
    <div><h2>🛵 Live Orders</h2><p>Monitor dispatch, delivery status &amp; rider assignments</p></div>
  </div>

  <div class="controls">
    <input class="search-input" type="text" id="searchInput" placeholder="🔍 Search by order code, customer, phone…" oninput="loadOrders()" />
    <select class="filter-select" id="statusFilter" onchange="loadOrders()">
      <option value="">All Statuses</option>
      <option value="pending">Pending</option>
      <option value="confirmed">Confirmed</option>
      <option value="preparing">Preparing</option>
      <option value="ready">Ready</option>
      <option value="rider_accepted">Rider Assigned</option>
      <option value="picked_up">Out for Delivery</option>
      <option value="delivered">Delivered</option>
      <option value="cancelled">Cancelled</option>
    </select>
  </div>

  <div class="section-card">
    <div style="overflow-x:auto;">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Sr.</th>
            <th>Order Code</th>
            <th>Customer</th>
            <th>Restaurant</th>
            <th>Total</th>
            <th>Payment</th>
            <th>Status</th>
            <th>Time</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="ordersTableBody">
          <tr><td colspan="9"><div class="empty-state"><div class="es-icon">🛵</div><p>Loading orders…</p></div></td></tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
function toggleSidebar() { document.getElementById('sidebar').classList.toggle('open'); }
function toggleDropdown() { document.getElementById('profileDropdown').classList.toggle('open'); }
document.addEventListener('click', function(e) {
  if (!e.target.closest('.header-profile')) document.getElementById('profileDropdown').classList.remove('open');
});

function loadOrders() {
  const search = document.getElementById('searchInput').value.trim();
  const status = document.getElementById('statusFilter').value;
  let url = 'php/get_orders.php?';
  if (search) url += 'search=' + encodeURIComponent(search) + '&';
  if (status) url += 'status=' + encodeURIComponent(status);
  const tbody = document.getElementById('ordersTableBody');

  fetch(url, { credentials: 'same-origin' })
    .then(r => r.json())
    .then(res => {
      if (!res.success || !res.data || res.data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="9"><div class="empty-state"><div class="es-icon">📭</div><p>No orders found.</p></div></td></tr>';
        return;
      }
      tbody.innerHTML = res.data.map((o, i) => {
        const status    = (o.status || 'pending').toLowerCase().replace(/ /g, '_');
        const payment   = (o.payment_status || 'unpaid').toLowerCase();
        const riderName = o.rider_first ? (o.rider_first + ' ' + (o.rider_last || '')).trim() : '—';
        const items     = (o.items || []).map(it => it.name || it.item_name || '').filter(Boolean).join(', ');
        const time      = o.placed_at ? new Date(o.placed_at).toLocaleString('en-IN') : '—';
        return `
          <tr>
            <td style="color:#64748B;font-size:13px;">${i + 1}</td>
            <td><strong>${o.order_code || '—'}</strong></td>
            <td>
              <div>${o.customer_name || '—'}</div>
              <div style="font-size:12px;color:#64748B;">${o.customer_phone || ''}</div>
            </td>
            <td>${o.restaurant_name || '—'}</td>
            <td style="font-weight:700;color:#FF4057;">₹${parseFloat(o.total_amount || 0).toLocaleString('en-IN')}</td>
            <td><span class="badge ${payment}">${payment}</span></td>
            <td><span class="badge ${status}">${status.replace(/_/g, ' ')}</span></td>
            <td style="font-size:13px;color:#64748B;">${time}</td>
            <td>
              ${status !== 'delivered' && status !== 'cancelled'
                ? `<button class="btn-outline btn-sm" onclick="markDelivered('${o.order_code || o.id}')">Mark Delivered</button>`
                : `<span style="color:#16A34A;font-size:13px;font-weight:700;">✓ Done</span>`
              }
            </td>
          </tr>`;
      }).join('');
    })
    .catch(() => {
      tbody.innerHTML = '<tr><td colspan="9"><div class="empty-state"><div class="es-icon">⚠️</div><p>Could not load orders.</p></div></td></tr>';
    });
}

function markDelivered(orderId) {
  fetch('php/update_order.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ order_id: orderId, status: 'delivered' }),
    credentials: 'same-origin'
  })
  .then(r => r.json())
  .then(data => { if (data.success) loadOrders(); })
  .catch(() => {});
}

loadOrders();
</script>
</body>
</html>
