<?php
/**
 * admin/bookings.php
 * CRAVINGO — Admin Table Booking Central Monitoring Dashboard
 * Allows Admin to monitor all restaurant table bookings, review rejection reasons,
 * filter by status, and cancel bookings in exceptional circumstances.
 */

require_once __DIR__ . '/php/admin_auth.php';
$adminName    = $_SESSION['admin_name']    ?? 'Admin';
$adminRole    = $_SESSION['admin_role']    ?? 'Administrator';
$adminAvatar  = $_SESSION['admin_avatar']  ?? '';
$adminInitial = strtoupper(substr($adminName, 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Table Reservations — Cravingo Admin</title>
  <link rel="stylesheet" href="../zomato-common.css">
  <link rel="stylesheet" href="admin.css">
  <style>
    /* Specific overrides for bookings */
    .controls-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 14px;
      margin-bottom: 22px;
    }
    .filter-pills {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
    }
    .filter-pill {
      background: var(--bg-white);
      border: 1.5px solid var(--border);
      padding: 8px 18px;
      border-radius: 50px;
      font-size: 13px;
      font-weight: 700;
      color: var(--text-secondary);
      cursor: pointer;
      transition: all 0.2s;
    }
    .filter-pill:hover {
      border-color: var(--primary);
      color: var(--primary);
    }
    .filter-pill.active {
      background: var(--primary);
      border-color: var(--primary);
      color: #ffffff;
      box-shadow: 0 2px 8px rgba(255,64,87,0.3);
    }
    .btn-admin-cancel {
      background: #ffffff;
      border: 1.5px solid #EF4444;
      color: #EF4444;
      padding: 6px 14px;
      border-radius: 8px;
      font-size: 12px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.15s;
      white-space: nowrap;
    }
    .btn-admin-cancel:hover {
      background: #FEF2F2;
      box-shadow: 0 2px 6px rgba(239,68,68,0.2);
    }
    .rejection-text-box {
      font-size: 11.5px;
      color: #DC2626;
      font-weight: 600;
      background: #FEF2F2;
      padding: 5px 10px;
      border-radius: 6px;
      border: 1px solid #FECACA;
      margin-top: 6px;
      max-width: 200px;
      line-height: 1.4;
    }
    .table-responsive-box {
      background: var(--bg-white);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      box-shadow: var(--shadow-sm);
      overflow-x: auto;
    }
    .slot-chip {
      display: inline-block;
      background: #F8FAFC;
      border: 1px solid var(--border);
      padding: 3px 8px;
      border-radius: 6px;
      font-size: 12px;
      font-weight: 600;
      color: var(--text-primary);
    }
    .cust-info-block .name { font-weight: 800; color: var(--text-primary); font-size: 13.5px; }
    .cust-info-block .phone { font-size: 12px; color: var(--text-secondary); margin-top: 2px; }
  </style>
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
    <a href="dashboard.php" class="nav-link"><span class="nav-icon">📊</span><span class="nav-text">Dashboard</span></a>
    <a href="orders.php"    class="nav-link"><span class="nav-icon">🛵</span><span class="nav-text">Live Orders</span></a>
    <a href="bookings.php"  class="nav-link active"><span class="nav-icon">🪑</span><span class="nav-text">Table Bookings</span></a>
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
    <h1 class="page-title">Table Reservations</h1>
  </div>
  <div class="header-right">
    <button onclick="fetchAdminBookings()" class="btn-primary" style="padding: 7px 16px; font-size: 13px; font-weight: 700; border-radius: 8px; border: 1.5px solid var(--border); background: var(--bg-white); color: var(--text-primary); cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
      🔄 Refresh
    </button>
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

<!-- Main content (uses proper .main-content class with sidebar offset) -->
<div class="main-content">

  <div class="page-header" style="margin-bottom: 24px;">
    <h2 style="font-size: 22px; font-weight: 800; color: var(--text-primary);">Restaurant Table Reservations 🪑</h2>
    <p style="color: var(--text-secondary); font-size: 13.5px; margin-top: 4px;">Monitor incoming table reservations, restaurant approvals, and rejections</p>
  </div>

  <!-- Summary stats -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon orange">⏳</div>
      <div>
        <div class="stat-num" id="statPending" style="color: #D97706;">0</div>
        <div class="stat-label">Pending Approval</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon green">✓</div>
      <div>
        <div class="stat-num" id="statConfirmed" style="color: #16A34A;">0</div>
        <div class="stat-label">Confirmed Bookings</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon red">✗</div>
      <div>
        <div class="stat-num" id="statRejected" style="color: #DC2626;">0</div>
        <div class="stat-label">Rejected Bookings</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon blue">📅</div>
      <div>
        <div class="stat-num" id="statTotal" style="color: var(--text-primary);">0</div>
        <div class="stat-label">Total Reservations</div>
      </div>
    </div>
  </div>

  <!-- Controls: Search bar + Status Filter Pills -->
  <div class="controls-row">
    <div class="filter-pills">
      <button class="filter-pill active" onclick="setAdminFilter('all', this)">All Reservations</button>
      <button class="filter-pill" onclick="setAdminFilter('pending', this)">Pending (<span id="pillPending">0</span>)</button>
      <button class="filter-pill" onclick="setAdminFilter('confirmed', this)">Confirmed</button>
      <button class="filter-pill" onclick="setAdminFilter('rejected', this)">Rejected</button>
      <button class="filter-pill" onclick="setAdminFilter('cancelled', this)">Cancelled</button>
    </div>

    <div style="flex: 1; max-width: 320px; min-width: 220px;">
      <input type="text" id="adminSearchInput" class="search-input" placeholder="🔍 Search restaurant, customer, ID…" oninput="renderAdminTable()" style="width: 100%; padding: 9px 14px; border: 1.5px solid var(--border); border-radius: 8px; font-size: 13px; outline: none; background: #fff;">
    </div>
  </div>

  <!-- Table Card Wrapper -->
  <div class="table-responsive-box">
    <table class="admin-table">
      <thead>
        <tr>
          <th style="width:65px;text-align:center;">Sr. No.</th>
          <th>Booking ID</th>
          <th>Restaurant</th>
          <th>Customer</th>
          <th>Date &amp; Slot</th>
          <th>Table &amp; Guests</th>
          <th>Special Request</th>
          <th>Status</th>
          <th style="text-align:right;">Admin Action</th>
        </tr>
      </thead>
      <tbody id="adminBookingsTbody">
        <tr>
          <td colspan="9" style="text-align:center;padding:40px;color:var(--text-secondary);">
            Loading restaurant table reservations...
          </td>
        </tr>
      </tbody>
    </table>
  </div>

</div>

<script>
let adminBookings = [];
let adminFilter = 'all';

async function fetchAdminBookings() {
  try {
    const res = await fetch('../php/get_table_bookings.php');
    const data = await res.json();
    if (data.success && Array.isArray(data.bookings)) {
      adminBookings = data.bookings;
    } else {
      adminBookings = [];
    }
    renderAdminTable();
    updateAdminStats();
  } catch(e) {
    document.getElementById('adminBookingsTbody').innerHTML = `
      <tr><td colspan="9" style="text-align:center;padding:30px;color:#EF4444;">Error loading table reservations from backend.</td></tr>
    `;
  }
}

function updateAdminStats() {
  const pending   = adminBookings.filter(b => (b.status || 'pending').toLowerCase() === 'pending').length;
  const confirmed = adminBookings.filter(b => (b.status || '').toLowerCase() === 'confirmed').length;
  const rejected  = adminBookings.filter(b => (b.status || '').toLowerCase() === 'rejected').length;

  document.getElementById('statPending').textContent   = pending;
  document.getElementById('statConfirmed').textContent = confirmed;
  document.getElementById('statRejected').textContent  = rejected;
  document.getElementById('statTotal').textContent     = adminBookings.length;
  document.getElementById('pillPending').textContent   = pending;
}

function setAdminFilter(f, btn) {
  adminFilter = f;
  document.querySelectorAll('.filter-pill').forEach(p => p.classList.remove('active'));
  if (btn) btn.classList.add('active');
  renderAdminTable();
}

function renderAdminTable() {
  const tbody = document.getElementById('adminBookingsTbody');
  const search = (document.getElementById('adminSearchInput')?.value || '').toLowerCase().trim();

  let list = adminBookings;

  // Filter by status tab
  if (adminFilter !== 'all') {
    list = list.filter(b => (b.status || 'pending').toLowerCase() === adminFilter.toLowerCase());
  }

  // Filter by search query
  if (search) {
    list = list.filter(b => {
      const bId = (b.booking_id || b.id || '').toLowerCase();
      const rest = (b.restaurant_name || b.restaurant || '').toLowerCase();
      const name = (b.customer_name || b.name || '').toLowerCase();
      const phone = (b.customer_phone || b.phone || '').toLowerCase();
      return bId.includes(search) || rest.includes(search) || name.includes(search) || phone.includes(search);
    });
  }

  if (list.length === 0) {
    tbody.innerHTML = `
      <tr>
        <td colspan="9" style="text-align:center;padding:45px 20px;color:var(--text-secondary);">
          <div style="font-size:36px;margin-bottom:8px;">🪑</div>
          <div style="font-size:15px;font-weight:700;color:var(--text-primary);">No table reservations found</div>
          <div style="font-size:12.5px;margin-top:4px;">Try selecting another filter or clearing the search.</div>
        </td>
      </tr>`;
    return;
  }

  tbody.innerHTML = list.map((b, idx) => {
    const srNo = idx + 1;
    const bId = b.booking_id || b.id || 'N/A';
    const status = (b.status || 'pending').toLowerCase();
    const rest = b.restaurant_name || b.restaurant || 'Grand Cravingo Hotel';
    const name = b.customer_name || b.name || 'Guest';
    const phone = b.customer_phone || b.phone || '—';
    const date = b.booking_date || b.date || '—';
    const time = b.booking_time || b.time || '—';
    const table = b.table_type || b.table || 'Table';
    const guests = b.guests || (b.guest_count ? b.guest_count + ' Guests' : '2 Guests');
    const special = b.special_requests || b.special_request || '';
    const reason = b.rejection_reason || '';

    let badgeClass = 'pending';
    let badgeText  = 'Pending';
    if (status === 'confirmed') { badgeClass = 'delivered'; badgeText = 'Confirmed'; }
    else if (status === 'rejected') { badgeClass = 'cancelled'; badgeText = 'Rejected'; }
    else if (status === 'cancelled') { badgeClass = 'inactive'; badgeText = 'Cancelled'; }

    let reasonBox = '';
    if (status === 'rejected' && reason) {
      reasonBox = `<div class="rejection-text-box">⚠️ Reason: ${escapeHtml(reason)}</div>`;
    }

    let cancelBtn = '';
    if (status !== 'cancelled') {
      cancelBtn = `<button class="btn-admin-cancel" onclick="adminCancelBooking('${bId}')">Cancel (Admin)</button>`;
    } else {
      cancelBtn = `<span style="font-size:12px;color:var(--text-secondary);font-weight:600;">Cancelled</span>`;
    }

    return `
      <tr>
        <td style="font-weight:700;color:var(--text-secondary);text-align:center;">
          ${srNo}
        </td>
        <td>
          <span style="font-family:monospace;font-weight:700;font-size:12.5px;background:#F1F5F9;padding:3px 7px;border-radius:5px;">${escapeHtml(bId)}</span>
        </td>
        <td style="font-weight:800;color:var(--text-primary);">
          ${escapeHtml(rest)}
        </td>
        <td>
          <div class="cust-info-block">
            <div class="name">${escapeHtml(name)}</div>
            <div class="phone">📞 ${escapeHtml(phone)}</div>
          </div>
        </td>
        <td>
          <div><span class="slot-chip">📅 ${escapeHtml(date)}</span></div>
          <div style="margin-top:3px;"><span class="slot-chip">⏰ ${escapeHtml(time)}</span></div>
        </td>
        <td>
          <div style="font-weight:700;font-size:13px;color:var(--text-primary);">🪑 ${escapeHtml(table)}</div>
          <div style="font-size:12px;color:var(--text-secondary);margin-top:2px;">👥 ${escapeHtml(guests)}</div>
        </td>
        <td>
          <div style="max-width:180px;font-size:12px;color:var(--text-secondary);word-break:break-word;">
            ${special ? escapeHtml(special) : '<span style="color:#CBD5E1;">None</span>'}
          </div>
        </td>
        <td>
          <span class="badge ${badgeClass}">${badgeText}</span>
          ${reasonBox}
        </td>
        <td style="text-align:right;">
          ${cancelBtn}
        </td>
      </tr>
    `;
  }).join('');
}

async function adminCancelBooking(bId) {
  if (!confirm(`Are you sure you want to perform emergency administrative cancellation for Booking ${bId}?`)) {
    return;
  }
  try {
    const res = await fetch('../php/update_table_booking_status.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ booking_id: bId, status: 'cancelled' })
    });
    const d = await res.json();
    if (d.success) {
      alert(`Booking ${bId} cancelled successfully.`);
      fetchAdminBookings();
    } else {
      alert(d.message || 'Could not cancel booking.');
    }
  } catch(e) {
    alert('Server error.');
  }
}

function escapeHtml(str) {
  if (!str) return '';
  return String(str).replace(/[&<>"']/g, function(m) {
    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
  });
}

function toggleSidebar() {
  document.getElementById('sidebar')?.classList.toggle('active');
}

function toggleDropdown() {
  document.getElementById('profileDropdown')?.classList.toggle('open');
}

document.addEventListener('click', function(e) {
  const profile = document.querySelector('.header-profile');
  const dropdown = document.getElementById('profileDropdown');
  if (dropdown && profile && !profile.contains(e.target)) {
    dropdown.classList.remove('open');
  }
});

fetchAdminBookings();
</script>

</body>
</html>
