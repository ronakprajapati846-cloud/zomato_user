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
    <a href="bookings.php"    class="nav-link"><span class="nav-icon">🪑</span><span class="nav-text">Table Bookings</span></a>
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
    <div><h2>🏍️ Rider Fleet</h2><p><span id="registeredRiderLabel">Registered riders</span> · real-time duty status, trips &amp; vehicle details</p></div>
    <button class="btn-primary" onclick="openRiderModal()">+ Add Rider</button>
  </div>

  <!-- Rider mini-stats -->
  <div class="stats-grid" style="grid-template-columns:repeat(auto-fit,minmax(160px,1fr));margin-bottom:24px;">
    <div class="stat-card">
      <div class="stat-icon purple">🏍️</div>
      <div><div class="stat-num" id="rsTotal">—</div><div class="stat-label">Registered Riders</div></div>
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

<!-- Add/Edit Rider Modal -->
<div id="riderModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;overflow-y:auto;">
  <div style="background:#fff;border-radius:16px;padding:32px;width:100%;max-width:520px;margin:16px auto;box-shadow:0 20px 60px rgba(0,0,0,0.3);">
    <h3 id="riderModalTitle" style="margin:0 0 24px;font-size:20px;">Add Rider</h3>
    <form id="riderForm" onsubmit="saveRider(event)">
      <input type="hidden" id="riderId" />
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
        <div>
          <label style="font-size:13px;font-weight:600;color:#374151;">First Name *</label>
          <input type="text" id="rnFirst" required placeholder="Raju" style="width:100%;padding:10px 12px;border:1.5px solid #E5E7EB;border-radius:8px;margin-top:4px;font-size:14px;box-sizing:border-box;" />
        </div>
        <div>
          <label style="font-size:13px;font-weight:600;color:#374151;">Last Name</label>
          <input type="text" id="rnLast" placeholder="Kumar" style="width:100%;padding:10px 12px;border:1.5px solid #E5E7EB;border-radius:8px;margin-top:4px;font-size:14px;box-sizing:border-box;" />
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
        <div>
          <label style="font-size:13px;font-weight:600;color:#374151;">Phone *</label>
          <input type="tel" id="rnPhone" required placeholder="9876543210" style="width:100%;padding:10px 12px;border:1.5px solid #E5E7EB;border-radius:8px;margin-top:4px;font-size:14px;box-sizing:border-box;" />
        </div>
        <div>
          <label style="font-size:13px;font-weight:600;color:#374151;">Email</label>
          <input type="email" id="rnEmail" placeholder="rider@email.com" style="width:100%;padding:10px 12px;border:1.5px solid #E5E7EB;border-radius:8px;margin-top:4px;font-size:14px;box-sizing:border-box;" />
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
        <div>
          <label style="font-size:13px;font-weight:600;color:#374151;">City / Zone</label>
          <input type="text" id="rnCity" placeholder="Mumbai" style="width:100%;padding:10px 12px;border:1.5px solid #E5E7EB;border-radius:8px;margin-top:4px;font-size:14px;box-sizing:border-box;" />
        </div>
        <div>
          <label style="font-size:13px;font-weight:600;color:#374151;">Vehicle Type</label>
          <select id="rnVehicle" style="width:100%;padding:10px 12px;border:1.5px solid #E5E7EB;border-radius:8px;margin-top:4px;font-size:14px;box-sizing:border-box;">
            <option value="">Select…</option>
            <option value="Bike">Bike</option>
            <option value="Scooter">Scooter</option>
            <option value="Bicycle">Bicycle</option>
            <option value="Car">Car</option>
          </select>
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
        <div>
          <label style="font-size:13px;font-weight:600;color:#374151;">Vehicle Number</label>
          <input type="text" id="rnVehicleNo" placeholder="MH12AB1234" style="width:100%;padding:10px 12px;border:1.5px solid #E5E7EB;border-radius:8px;margin-top:4px;font-size:14px;box-sizing:border-box;" />
        </div>
        <div>
          <label style="font-size:13px;font-weight:600;color:#374151;">App Password</label>
          <input type="password" id="rnPassword" placeholder="Leave blank to keep" style="width:100%;padding:10px 12px;border:1.5px solid #E5E7EB;border-radius:8px;margin-top:4px;font-size:14px;box-sizing:border-box;" />
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:20px;">
        <div>
          <label style="font-size:13px;font-weight:600;color:#374151;">Status</label>
          <select id="rnStatus" style="width:100%;padding:10px 12px;border:1.5px solid #E5E7EB;border-radius:8px;margin-top:4px;font-size:14px;box-sizing:border-box;">
            <option value="1">Active</option>
            <option value="0">Inactive</option>
          </select>
        </div>
        <div>
          <label style="font-size:13px;font-weight:600;color:#374151;">Verified</label>
          <select id="rnVerified" style="width:100%;padding:10px 12px;border:1.5px solid #E5E7EB;border-radius:8px;margin-top:4px;font-size:14px;box-sizing:border-box;">
            <option value="0">Not Verified</option>
            <option value="1">Verified ✓</option>
          </select>
        </div>
      </div>
      <div id="riderFormMsg" style="margin-bottom:12px;font-size:13px;"></div>
      <div style="display:flex;gap:12px;justify-content:flex-end;">
        <button type="button" onclick="closeRiderModal()" style="padding:10px 20px;border:1.5px solid #E5E7EB;border-radius:8px;background:#fff;cursor:pointer;font-size:14px;">Cancel</button>
        <button type="submit" style="padding:10px 24px;background:#FF4057;color:#fff;border:none;border-radius:8px;cursor:pointer;font-size:14px;font-weight:600;">Save Rider</button>
      </div>
    </form>
  </div>
</div>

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
      const label = document.getElementById('registeredRiderLabel');
      if (label) {
        const n = Number(d.total_riders || 0);
        label.textContent = n + ' rider' + (n === 1 ? '' : 's') + ' registered';
      }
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
    const name      = ((r.first_name || '') + ' ' + (r.last_name || '')).trim() || r.name || '—';
    const initial   = (r.first_name || r.name || 'R')[0].toUpperCase();
    const colorIdx  = (start + i) % RIDER_COLORS.length;
    const color     = RIDER_COLORS[colorIdx];
    const isOnline  = r.is_online == 1 || r.is_online === true || r.is_online === 'true'
                   || r.is_available == 1 || r.is_available === true || r.is_available === 'true'
                   || ['online', 'available', 'busy', 'on_delivery'].includes((r.status || '').toLowerCase());
    const isBusy    = parseInt(r.active_orders || 0) > 0;
    const phone     = r.phone || '—';
    const city      = r.city  || '—';
    const vehicle   = r.vehicle_type || r.vehicle || '—';
    const vehicleNo = r.vehicle_number || r.vehicle_no || '—';
    const completed = parseInt(r.completed_deliveries || 0).toLocaleString();
    const assigned  = parseInt(r.active_orders || 0);
    const rating    = parseFloat(r.rating || 0);

    const hasPhoto  = (r.profile_photo_url || r.profile_image) && (r.profile_photo_url || r.profile_image) !== 'null';
    const photoUrl  = r.profile_photo_url || r.profile_image || '';
    const avatarHtml = hasPhoto
      ? `<img src="${photoUrl}" style="width:34px;height:34px;border-radius:50%;object-fit:cover;" alt="" />`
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
        <td><button class="btn-outline btn-sm" onclick='openRiderModal(${JSON.stringify(r)})'>Edit</button></td>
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
setInterval(loadRiderMiniStats, 15000);
loadRiders();
setInterval(function() { loadRiders(true); }, 15000);

// ── Rider Modal ─────────────────────────────────────────────
function openRiderModal(r) {
  document.getElementById('riderId').value      = r?.id || '';
  document.getElementById('rnFirst').value      = r?.first_name || '';
  document.getElementById('rnLast').value       = r?.last_name || '';
  document.getElementById('rnPhone').value      = r?.phone || '';
  document.getElementById('rnEmail').value      = r?.email || '';
  document.getElementById('rnCity').value       = r?.city || '';
  document.getElementById('rnVehicle').value    = r?.vehicle_type || '';
  document.getElementById('rnVehicleNo').value  = r?.vehicle_number || '';
  document.getElementById('rnPassword').value   = '';
  document.getElementById('rnStatus').value     = (r?.is_active !== undefined) ? String(r.is_active) : '1';
  document.getElementById('rnVerified').value   = (r?.is_verified !== undefined) ? String(r.is_verified) : '0';
  document.getElementById('riderModalTitle').textContent = r ? 'Edit Rider' : 'Add Rider';
  document.getElementById('riderFormMsg').textContent = '';
  document.getElementById('riderModal').style.display = 'flex';
}
function closeRiderModal() { document.getElementById('riderModal').style.display = 'none'; }
document.getElementById('riderModal').addEventListener('click', function(e) {
  if (e.target === this) closeRiderModal();
});

function saveRider(e) {
  e.preventDefault();
  const msg = document.getElementById('riderFormMsg');
  msg.textContent = 'Saving…';
  msg.style.color = '#6B7280';
  const body = {
    id:             document.getElementById('riderId').value,
    first_name:     document.getElementById('rnFirst').value.trim(),
    last_name:      document.getElementById('rnLast').value.trim(),
    phone:          document.getElementById('rnPhone').value.trim(),
    email:          document.getElementById('rnEmail').value.trim(),
    city:           document.getElementById('rnCity').value.trim(),
    vehicle_type:   document.getElementById('rnVehicle').value,
    vehicle_number: document.getElementById('rnVehicleNo').value.trim(),
    password:       document.getElementById('rnPassword').value,
    is_active:      parseInt(document.getElementById('rnStatus').value),
    is_verified:    parseInt(document.getElementById('rnVerified').value),
  };
  fetch('php/save_rider.php', {
    method: 'POST',
    credentials: 'same-origin',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(body),
  }).then(r => r.json()).then(res => {
    if (res.success) {
      closeRiderModal();
      loadRiders();
      loadRiderMiniStats();
    } else {
      msg.textContent = res.message || 'Error saving rider.';
      msg.style.color = '#EF4444';
    }
  }).catch(() => {
    msg.textContent = 'Network error.';
    msg.style.color = '#EF4444';
  });
}
</script>
</body>
</html>
