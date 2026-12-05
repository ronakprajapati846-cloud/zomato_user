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
  <title>Restaurants — Cravingo Admin</title>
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
    <a href="restaurants.php" class="nav-link active"><span class="nav-icon">🍴</span><span class="nav-text">Restaurants</span></a>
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
    <h1 class="page-title">Restaurant Partners</h1>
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
    <div><h2>🍴 Restaurant Partners</h2><p>Registered outlets, cloud kitchens &amp; dine-out partners</p></div>
    <button class="btn-primary" onclick="openModal()">+ Add Restaurant</button>
  </div>

  <div class="controls">
    <input class="search-input" type="text" id="searchInput" placeholder="🔍 Search by name, city, cuisine…" oninput="loadRestaurants()" />
  </div>

  <div class="section-card">
    <div style="overflow-x:auto;">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Sr.</th>
            <th>Restaurant</th>
            <th>City</th>
            <th>Cuisine</th>
            <th>Rating</th>
            <th>Completed Orders</th>
            <th>Gross Sales</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="restaurantsTableBody">
          <tr><td colspan="9"><div class="empty-state"><div class="es-icon">🍴</div><p>Loading restaurants…</p></div></td></tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add/Edit Restaurant Modal -->
<div id="restModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;overflow-y:auto;">
  <div style="background:#fff;border-radius:16px;padding:32px;width:100%;max-width:520px;margin:16px auto;box-shadow:0 20px 60px rgba(0,0,0,0.3);">
    <h3 id="restModalTitle" style="margin:0 0 24px;font-size:20px;">Add Restaurant</h3>
    <form id="restForm" onsubmit="saveRestaurant(event)">
      <input type="hidden" id="restId" />
      <div style="margin-bottom:12px;">
        <label style="font-size:13px;font-weight:600;color:#374151;">Restaurant Name *</label>
        <input type="text" id="rName" required placeholder="Pizza Palace" style="width:100%;padding:10px 12px;border:1.5px solid #E5E7EB;border-radius:8px;margin-top:4px;font-size:14px;box-sizing:border-box;" />
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
        <div>
          <label style="font-size:13px;font-weight:600;color:#374151;">Owner Name</label>
          <input type="text" id="rOwner" placeholder="Rajesh Sharma" style="width:100%;padding:10px 12px;border:1.5px solid #E5E7EB;border-radius:8px;margin-top:4px;font-size:14px;box-sizing:border-box;" />
        </div>
        <div>
          <label style="font-size:13px;font-weight:600;color:#374151;">Phone</label>
          <input type="tel" id="rPhone" placeholder="9876543210" style="width:100%;padding:10px 12px;border:1.5px solid #E5E7EB;border-radius:8px;margin-top:4px;font-size:14px;box-sizing:border-box;" />
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
        <div>
          <label style="font-size:13px;font-weight:600;color:#374151;">Email</label>
          <input type="email" id="rEmail" placeholder="restaurant@cravingo.com" style="width:100%;padding:10px 12px;border:1.5px solid #E5E7EB;border-radius:8px;margin-top:4px;font-size:14px;box-sizing:border-box;" />
        </div>
        <div>
          <label style="font-size:13px;font-weight:600;color:#374151;">City</label>
          <input type="text" id="rCity" placeholder="Mumbai" style="width:100%;padding:10px 12px;border:1.5px solid #E5E7EB;border-radius:8px;margin-top:4px;font-size:14px;box-sizing:border-box;" />
        </div>
      </div>
      <div style="margin-bottom:12px;">
        <label style="font-size:13px;font-weight:600;color:#374151;">Address</label>
        <input type="text" id="rAddress" placeholder="Shop 12, Food Street" style="width:100%;padding:10px 12px;border:1.5px solid #E5E7EB;border-radius:8px;margin-top:4px;font-size:14px;box-sizing:border-box;" />
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
        <div>
          <label style="font-size:13px;font-weight:600;color:#374151;">Cuisine Type</label>
          <input type="text" id="rCuisine" placeholder="Indian, Chinese" style="width:100%;padding:10px 12px;border:1.5px solid #E5E7EB;border-radius:8px;margin-top:4px;font-size:14px;box-sizing:border-box;" />
        </div>
        <div>
          <label style="font-size:13px;font-weight:600;color:#374151;">Rating</label>
          <input type="number" id="rRating" min="0" max="5" step="0.1" placeholder="4.5" style="width:100%;padding:10px 12px;border:1.5px solid #E5E7EB;border-radius:8px;margin-top:4px;font-size:14px;box-sizing:border-box;" />
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
        <div>
          <label style="font-size:13px;font-weight:600;color:#374151;">Login Password</label>
          <input type="password" id="rPassword" placeholder="Leave blank to keep" style="width:100%;padding:10px 12px;border:1.5px solid #E5E7EB;border-radius:8px;margin-top:4px;font-size:14px;box-sizing:border-box;" />
        </div>
        <div>
          <label style="font-size:13px;font-weight:600;color:#374151;">Status</label>
          <select id="rStatus" style="width:100%;padding:10px 12px;border:1.5px solid #E5E7EB;border-radius:8px;margin-top:4px;font-size:14px;box-sizing:border-box;">
            <option value="1">Active / Open</option>
            <option value="0">Inactive / Closed</option>
          </select>
        </div>
      </div>
      <div id="restFormMsg" style="margin-bottom:12px;font-size:13px;"></div>
      <div style="display:flex;gap:12px;justify-content:flex-end;">
        <button type="button" onclick="closeRestModal()" style="padding:10px 20px;border:1.5px solid #E5E7EB;border-radius:8px;background:#fff;cursor:pointer;font-size:14px;">Cancel</button>
        <button type="submit" style="padding:10px 24px;background:#FF4057;color:#fff;border:none;border-radius:8px;cursor:pointer;font-size:14px;font-weight:600;">Save Restaurant</button>
      </div>
    </form>
  </div>
</div>

<script>
function toggleSidebar() { document.getElementById('sidebar').classList.toggle('open'); }
function toggleDropdown() { document.getElementById('profileDropdown').classList.toggle('open'); }
document.addEventListener('click', function(e) {
  if (!e.target.closest('.header-profile')) document.getElementById('profileDropdown').classList.remove('open');
});

function openModal(r) {
  document.getElementById('restId').value    = r?.id || '';
  document.getElementById('rName').value     = r?.name || '';
  document.getElementById('rOwner').value    = r?.owner_name || '';
  document.getElementById('rPhone').value    = r?.phone || '';
  document.getElementById('rEmail').value    = r?.email || '';
  document.getElementById('rCity').value     = r?.city || '';
  document.getElementById('rAddress').value  = r?.address || '';
  document.getElementById('rCuisine').value  = r?.cuisine_type || '';
  document.getElementById('rRating').value   = r?.rating || '';
  document.getElementById('rPassword').value = '';
  document.getElementById('rStatus').value   = (r?.is_active !== undefined) ? String(r.is_active) : '1';
  document.getElementById('restModalTitle').textContent = r ? 'Edit Restaurant' : 'Add Restaurant';
  document.getElementById('restFormMsg').textContent = '';
  document.getElementById('restModal').style.display = 'flex';
}
function closeRestModal() { document.getElementById('restModal').style.display = 'none'; }
document.getElementById('restModal').addEventListener('click', function(e) {
  if (e.target === this) closeRestModal();
});

function saveRestaurant(e) {
  e.preventDefault();
  const msg = document.getElementById('restFormMsg');
  msg.textContent = 'Saving…';
  msg.style.color = '#6B7280';
  const body = {
    id:           document.getElementById('restId').value,
    name:         document.getElementById('rName').value.trim(),
    owner_name:   document.getElementById('rOwner').value.trim(),
    phone:        document.getElementById('rPhone').value.trim(),
    email:        document.getElementById('rEmail').value.trim(),
    city:         document.getElementById('rCity').value.trim(),
    address:      document.getElementById('rAddress').value.trim(),
    cuisine_type: document.getElementById('rCuisine').value.trim(),
    rating:       parseFloat(document.getElementById('rRating').value || 4),
    password:     document.getElementById('rPassword').value,
    is_active:    parseInt(document.getElementById('rStatus').value),
    is_open:      parseInt(document.getElementById('rStatus').value),
  };
  fetch('php/save_restaurant.php', {
    method: 'POST',
    credentials: 'same-origin',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(body),
  }).then(r => r.json()).then(res => {
    if (res.success) {
      closeRestModal();
      loadRestaurants();
    } else {
      msg.textContent = res.message || 'Error saving restaurant.';
      msg.style.color = '#EF4444';
    }
  }).catch(() => {
    msg.textContent = 'Network error.';
    msg.style.color = '#EF4444';
  });
}

function loadRestaurants() {
  const search = document.getElementById('searchInput').value.trim();
  const url    = 'php/get_restaurants.php' + (search ? '?search=' + encodeURIComponent(search) : '');
  const tbody  = document.getElementById('restaurantsTableBody');

  fetch(url, { credentials: 'same-origin' })
    .then(r => r.json())
    .then(res => {
      if (!res.success || !res.data || res.data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="9"><div class="empty-state"><div class="es-icon">🍴</div><p>No restaurants found. <a href="#" onclick="openModal();return false;">Add one?</a></p></div></td></tr>';
        return;
      }
      tbody.innerHTML = res.data.map((r, i) => {
        const isOpen    = parseInt(r.is_open) === 1 || r.status === 'open' || parseInt(r.is_active) === 1;
        const rating    = parseFloat(r.rating || 0).toFixed(1);
        const earnings  = parseFloat(r.total_earnings || 0).toLocaleString('en-IN');
        const completed = parseInt(r.delivered_orders || r.completed_orders || 0).toLocaleString();
        const logoHtml  = r.logo_url
          ? `<img src="${r.logo_url}" style="width:32px;height:32px;border-radius:50%;object-fit:cover;margin-right:10px;" onerror="this.style.display='none'" />`
          : `<div class="row-avatar" style="background:linear-gradient(135deg,#FF4057,#FF6B6B);margin-right:10px;">${(r.name||'R')[0].toUpperCase()}</div>`;
        return `
          <tr>
            <td style="color:#64748B;font-size:13px;">${i + 1}</td>
            <td>
              <div style="display:flex;align-items:center;">
                ${logoHtml}
                <div>
                  <div style="font-weight:700;">${r.name || '—'}</div>
                  <div style="font-size:12px;color:#64748B;">${r.owner_name || r.email || '—'}</div>
                </div>
              </div>
            </td>
            <td>${r.city || '—'}</td>
            <td>${r.cuisine_type || r.cuisine || '—'}</td>
            <td><span class="rating-badge">${rating} ★</span></td>
            <td><strong>${completed}</strong></td>
            <td style="font-weight:700;color:#16A34A;">₹${earnings}</td>
            <td><span class="badge ${isOpen ? 'open' : 'closed'}">${isOpen ? 'Open' : 'Closed'}</span></td>
            <td><button class="btn-outline btn-sm" onclick='openModal(${JSON.stringify(r)})'>Edit</button></td>
          </tr>`;
      }).join('');
    })
    .catch(() => {
      tbody.innerHTML = '<tr><td colspan="9"><div class="empty-state"><div class="es-icon">⚠️</div><p>Could not load restaurants.</p></div></td></tr>';
    });
}
loadRestaurants();
</script>
</body>
</html>
