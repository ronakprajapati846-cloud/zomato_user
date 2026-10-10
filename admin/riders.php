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

  <!-- Page header -->
  <div class="page-header">
    <div><h2>🏍️ Rider Fleet</h2><p>Real-time rider duty status, trips &amp; vehicle details</p></div>
  </div>

  <!-- Rider mini-stats -->
  <div class="stats-grid" style="grid-template-columns:repeat(auto-fit,minmax(160px,1fr));margin-bottom:24px;">
    <div class="stat-card">
      <div class="stat-icon purple">🏍️</div>
      <div><div class="stat-num" id="rsTotal">—</div><div class="stat-label">Total Riders</div></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon green">🟢</div>
      <div><div class="stat-num" id="rsOnline">—</div><div class="stat-label">Online</div></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon grey">⚫</div>
      <div><div class="stat-num" id="rsOffline">—</div><div class="stat-label">Offline</div></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon orange">🔄</div>
      <div><div class="stat-num" id="rsBusy">—</div><div class="stat-label">Busy</div></div>
    </div>
  </div>

  <!-- Filter bar -->
  <div class="filter-bar">
    <input class="search-input filter-bar" type="text" id="searchInput" placeholder="🔍 Search by name, phone, vehicle…" oninput="filterChanged()" style="flex:1;min-width:220px;" />
    <select class="filter-select" id="statusFilter" onchange="filterChanged()">
      <option value="">All Riders</option>
      <option value="online">🟢 Online</option>
      <option value="offline">⚫ Offline</option>
      <option value="busy">🔄 Busy</option>
    </select>
  </div>

  <!-- Rider table -->
  <div class="section-card">
    <div style="overflow-x:auto;">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Sr.</th>
            <th>Rider</th>
            <th>Phone</th>
            <th>City / Zone</th>
            <th>Vehicle</th>
            <th>Online Status</th>
            <th>Availability</th>
            <th>Assigned</th>
            <th>Completed</th>
            <th>Rating</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="ridersTableBody">
          <tr><td colspan="11"><div class="empty-state"><div class="es-icon">🏍️</div><p>Loading riders…</p></div></td></tr>
        </tbody>
      </table>
    </div>
    <div id="paginationWrap" class="pagination" style="display:none;"></div>
    <div id="paginationInfo" class="pagination-info" style="text-align:center;margin-top:8px;"></div>
  </div>

</div><!-- end main-content -->

<script>
const RIDER_COLORS = ['#3B82F6','#8B5CF6','#10B981','#F59E0B','#EF4444','#EC4899'];
const PAGE_SIZE = 20;
let allRiders = [];
let currentPage = 1;

function toggleSidebar() { document.getElementById('sidebar').classList.toggle('open'); }
function toggleDropdown() { document.getElementById('profileDropdown').classList.toggle('open'); }
document.addEventListener('click', function(e) {
  if (!e.target.closest('.header-profile')) document.getElementById('profileDropdown').classList.remove('open');
});

function filterChanged() {
  currentPage = 1;
  loadRiders();
}

async function loadRiderMiniStats() {
  try {
    const res  = await fetch('php/get_rider_stats.php');
    const data = await res.json();
    if (data.success && data.data) {
      const d = data.data;
      document.getElementById('rsTotal').textContent   = d.total_riders;
      document.getElementById('rsOnline').textContent  = d.online_riders;
      document.getElementById('rsOffline').textContent = d.offline_riders;
      document.getElementById('rsBusy').textContent    = d.busy_riders;
    }
  } catch(e) {}
}

function renderPage() {
  const tbody = document.getElementById('ridersTableBody');
  const paginationWrap = document.getElementById('paginationWrap');
  const paginationInfo = document.getElementById('paginationInfo');

  if (!allRiders.length) {
    const searchVal = document.getElementById('searchInput').value.trim();
    const statusVal = document.getElementById('statusFilter').value;
    const msg = (searchVal || statusVal) ? 'No riders match your filters.' : 'No riders registered yet.';
    tbody.innerHTML = `<tr><td colspan="11"><div class="empty-state"><div class="es-icon">🏍️</div><p>${msg}</p></div></td></tr>`;
    paginationWrap.style.display = 'none';
    paginationInfo.textContent = '';
    return;
  }

  const totalPages = Math.ceil(allRiders.length / PAGE_SIZE);
  currentPage = Math.min(currentPage, totalPages);
  const start = (currentPage - 1) * PAGE_SIZE;
  const end   = Math.min(start + PAGE_SIZE, allRiders.length);
  const pageData = allRiders.slice(start, end);

  tbody.innerHTML = pageData.map((r, i) => {
    const name      = ((r.first_name || '') + ' ' + (r.last_name || '')).trim() || '—';
    const initial   = (r.first_name || 'R')[0].toUpperCase();
    const colorIdx  = (start + i) % RIDER_COLORS.length;
    const color     = RIDER_COLORS[colorIdx];
    const isOnline  = parseInt(r.is_online  || 0) === 1;
    const isBusy    = parseInt(r.active_orders || 0) > 0;
    const phone     = r.phone || '—';
    const city      = r.city  || '—';
    const vehicle   = r.vehicle_type || r.vehicle || '—';
    const vehicleNo = r.vehicle_number || r.vehicle_no || '—';
    const completed = parseInt(r.completed_deliveries || 0).toLocaleString();
    const assigned  = parseInt(r.active_orders || 0);
    const rating    = parseFloat(r.rating || 0);

    const hasPhoto  = r.profile_photo_url && r.profile_photo_url !== 'null' && r.profile_photo_url.trim() !== '';
    const avatarHtml = hasPhoto
      ? `<img src="${r.profile_photo_url}" style="width:34px;height:34px;border-radius:50%;object-fit:cover;" alt="" />`
      : `<div class="row-avatar" style="background:${color};">${initial}</div>`;

    const onlineBadge = isOnline
      ? `<span class="badge online">🟢 Online</span>`
      : `<span class="badge offline">⚫ Offline</span>`;

    let availBadge;
    if (!isOnline) {
      availBadge = `<span class="badge offline">—</span>`;
    } else if (isBusy) {
      availBadge = `<span class="badge busy">🔄 Busy</span>`;
    } else {
      availBadge = `<span class="badge available">✅ Available</span>`;
    }

    const ratingHtml = rating > 0 ? `<span class="rating-badge">★ ${rating.toFixed(1)}</span>` : '—';

    return `
      <tr>
        <td style="color:#64748B;font-size:13px;">${start + i + 1}</td>
        <td>
          <div style="display:flex;align-items:center;gap:10px;">
            ${avatarHtml}
            <div>
              <div style="font-weight:700;">${name}</div>
              <div style="font-size:12px;color:#64748B;">#RIDER-${r.id}</div>
            </div>
          </div>
        </td>
        <td style="font-size:13px;">${phone}</td>
        <td>${city}</td>
        <td>
          <div>${vehicle}</div>
          <div style="font-size:12px;color:#64748B;">${vehicleNo}</div>
        </td>
        <td>${onlineBadge}</td>
        <td>${availBadge}</td>
        <td><strong>${assigned}</strong></td>
        <td><strong>${completed}</strong></td>
        <td>${ratingHtml}</td>
        <td><a href="#" class="btn-outline btn-sm">View</a></td>
      </tr>`;
  }).join('');

  // Pagination
  if (allRiders.length > PAGE_SIZE) {
    paginationWrap.style.display = 'flex';
    let btnHtml = `<button onclick="goPage(${currentPage-1})" ${currentPage===1?'disabled':''}>&#8592; Prev</button>`;
    const maxBtns = 7;
    let pStart = Math.max(1, currentPage - Math.floor(maxBtns/2));
    let pEnd   = Math.min(totalPages, pStart + maxBtns - 1);
    if (pEnd - pStart < maxBtns - 1) pStart = Math.max(1, pEnd - maxBtns + 1);
    for (let p = pStart; p <= pEnd; p++) {
      btnHtml += `<button onclick="goPage(${p})" class="${p===currentPage?'active-page':''}">  ${p}</button>`;
    }
    btnHtml += `<button onclick="goPage(${currentPage+1})" ${currentPage===totalPages?'disabled':''}> Next &#8594;</button>`;
    paginationWrap.innerHTML = btnHtml;
  } else {
    paginationWrap.style.display = 'none';
  }

  paginationInfo.textContent = `Showing ${start+1}–${end} of ${allRiders.length} riders`;
}

function goPage(p) {
  const totalPages = Math.ceil(allRiders.length / PAGE_SIZE);
  if (p < 1 || p > totalPages) return;
  currentPage = p;
  renderPage();
  window.scrollTo({top:0,behavior:'smooth'});
}

function loadRiders(silent) {
  const search = document.getElementById('searchInput').value.trim();
  const status = document.getElementById('statusFilter').value;
  let url = 'php/get_riders.php?';
  if (search) url += 'search=' + encodeURIComponent(search) + '&';
  if (status) url += 'status=' + encodeURIComponent(status);

  const tbody = document.getElementById('ridersTableBody');
  if (!silent) {
    tbody.innerHTML = '<tr><td colspan="11"><div class="empty-state"><div class="es-icon">🏍️</div><p>Loading riders…</p></div></td></tr>';
  }

  fetch(url, { credentials: 'same-origin' })
    .then(r => r.json())
    .then(res => {
      allRiders = (res.success && res.data) ? res.data : [];
      renderPage();
    })
    .catch(() => {
      tbody.innerHTML = '<tr><td colspan="11"><div class="empty-state"><div class="es-icon">⚠️</div><p>Could not load riders. Check DB connection.</p></div></td></tr>';
    });
}

loadRiderMiniStats();
setInterval(loadRiderMiniStats, 30000);
loadRiders();
setInterval(function() { loadRiders(true); }, 60000);
</script>
</body>
</html>
