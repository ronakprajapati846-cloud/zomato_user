<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Table Bookings — Cravingo Bite Rush</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../zomato-common.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Plus Jakarta Sans',system-ui,-apple-system,sans-serif;}
body{background:#f8fafc;color:#1e293b;min-height:100vh;}
.main{padding:40px 50px;max-width:1100px;margin:auto;}
.page-title{font-size:30px;font-weight:900;color:#1e293b;margin-bottom:6px;letter-spacing:-0.5px;}
.page-sub{color:#64748b;font-size:14px;margin-bottom:30px;}

/* Empty state */
.empty{text-align:center;padding:70px 20px;background:white;border-radius:16px;box-shadow:0 3px 12px rgba(0,0,0,0.05);border:1px solid #e2e8f0;}
.empty .icon{font-size:75px;margin-bottom:18px;}
.empty h3{font-size:22px;color:#1e293b;margin-bottom:10px;font-weight:800;}
.empty p{color:#64748b;font-size:15px;margin-bottom:25px;}
.empty a{display:inline-block;padding:13px 32px;background:linear-gradient(135deg,#e23744,#ff5252);color:white;border-radius:10px;text-decoration:none;font-weight:800;font-size:14px;box-shadow:0 4px 14px rgba(226,55,68,0.35);}

/* Booking card */
.booking-card{background:white;border-radius:16px;box-shadow:0 3px 12px rgba(0,0,0,0.05);border:1px solid #e2e8f0;margin-bottom:18px;overflow:hidden;display:flex;flex-wrap:wrap;transition:0.2s;}
.booking-card:hover{border-color:#cbd5e1;box-shadow:0 6px 20px rgba(0,0,0,0.08);}

.card-accent{width:6px;flex-shrink:0;}
.accent-pending{background:#F59E0B;}
.accent-confirmed{background:#10B981;}
.accent-rejected{background:#EF4444;}
.accent-cancelled{background:#94A3B8;}

.card-body{flex:1;padding:24px 28px;display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:18px;}
.card-left h3{font-size:19px;color:#1e293b;margin-bottom:10px;font-weight:800;display:flex;align-items:center;gap:8px;}
.detail-row{display:flex;gap:20px;flex-wrap:wrap;margin-bottom:8px;}
.detail-item{font-size:13.5px;color:#64748b;}
.detail-item span{font-weight:700;color:#1e293b;}
.booking-id{font-size:12px;color:#94a3b8;margin-top:8px;font-family:monospace;}

.card-right{display:flex;flex-direction:column;align-items:flex-end;gap:12px;}

/* BADGES */
.badge-status{
    padding:6px 16px;border-radius:30px;font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:0.5px;display:inline-block;
}
.status-pending   { background: #FFFBEB; color: #D97706; border: 1.5px solid #FDE68A; }
.status-confirmed { background: #ECFDF5; color: #059669; border: 1.5px solid #A7F3D0; }
.status-rejected  { background: #FEF2F2; color: #DC2626; border: 1.5px solid #FECACA; }
.status-cancelled { background: #F3F4F6; color: #6B7280; border: 1.5px solid #E5E7EB; }

/* REJECTION BOX */
.rejection-alert{
    width: 100%;
    margin-top: 14px;
    background: #FEF2F2;
    border: 1.5px solid #FECACA;
    border-radius: 12px;
    padding: 14px 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}
.rejection-text h4{
    color: #DC2626;
    font-size: 14px;
    font-weight: 800;
    margin-bottom: 3px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.rejection-text p{
    color: #991B1B;
    font-size: 13px;
    font-weight: 600;
}
.btn-rebook{
    background: #DC2626;
    color: white;
    padding: 8px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 12.5px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: 0.2s;
}
.btn-rebook:hover{
    background: #B91C1C;
    box-shadow: 0 4px 12px rgba(220,38,38,0.3);
}

.btn-cancel{padding:8px 18px;background:white;color:#e23744;border:1.5px solid #e23744;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;transition:0.2s;}
.btn-cancel:hover{background:#fff0f0;}

/* Summary box */
.summary{background:white;border-radius:16px;box-shadow:0 3px 12px rgba(0,0,0,0.05);border:1px solid #e2e8f0;padding:24px 28px;margin-bottom:30px;}
.summary h3{font-size:16px;font-weight:800;margin-bottom:14px;color:#1e293b;}
.sum-row{display:flex;justify-content:space-between;font-size:14px;color:#64748b;margin-bottom:8px;}
.sum-row span:last-child{font-weight:800;color:#1e293b;}

.btn-browse{display:inline-block;padding:12px 28px;background:linear-gradient(135deg,#e23744,#ff5252);color:white;border-radius:10px;text-decoration:none;font-weight:800;font-size:14px;margin-top:10px;box-shadow:0 4px 14px rgba(226,55,68,0.3);text-align:center;}

.toast{position:fixed;bottom:28px;left:50%;transform:translateX(-50%);background:#1c1c1c;color:white;padding:13px 28px;border-radius:30px;font-size:14px;z-index:9999;display:none;}
</style>
</head>
<body>

<!-- CRAVINGO COMMON HEADER -->
<nav class="zomato-header">
  <a href="../cravingo-index.php" class="zomato-logo">
    <div class="logo-badge">🍽️</div>
    <div class="logo-text">
      <span class="brand-name">CRAVINGO</span>
      <span class="brand-tag">Bite Rush</span>
    </div>
  </a>
  <div class="header-right">
    <a href="../cravingo-index.php" class="header-link">🏠 Home</a>
    <a href="../cravingo-dining.php" class="header-link">🍽️ Dining</a>
    <a href="../bar/index.php" class="header-link">🍸 Nightlife</a>
    <a href="index.php" class="header-link active">🏨 Hotel Booking</a>
    <a href="../cravingo-account.php" class="header-link">👤 Account</a>
  </div>
</nav>

<div class="main">
  <div class="page-title">My Table Reservations 🍽️</div>
  <div class="page-sub" id="pageSubtitle">Loading your restaurant table bookings...</div>

  <!-- Empty state -->
  <div class="empty" id="emptyState" style="display:none;">
    <div class="icon">🍽️</div>
    <h3>No bookings yet</h3>
    <p>You haven't reserved any restaurant tables yet. Browse venues and reserve your spot!</p>
    <a href="index.php">Browse &amp; Reserve Table</a>
  </div>

  <!-- Bookings list + summary -->
  <div id="bookingsContent" style="display:none;">
    <div style="display:flex;gap:28px;flex-wrap:wrap;align-items:flex-start;">

      <!-- Left: booking cards -->
      <div style="flex:2;min-width:320px;">
        <div id="bookingsList"></div>
      </div>

      <!-- Right: summary -->
      <div style="flex:1;min-width:280px;position:sticky;top:20px;">
        <div class="summary">
          <h3>Booking Overview</h3>
          <div class="sum-row"><span>Total Bookings</span><span id="sumTotal">0</span></div>
          <div class="sum-row"><span>Pending Approval</span><span id="sumPending" style="color:#D97706;">0</span></div>
          <div class="sum-row"><span>Confirmed</span><span id="sumConfirmed" style="color:#059669;">0</span></div>
          <div class="sum-row"><span>Rejected</span><span id="sumRejected" style="color:#DC2626;">0</span></div>
          <hr style="border:none;border-top:1px solid #f0f0f0;margin:14px 0;">
          <a href="index.php" class="btn-browse" style="display:block;">+ Book Another Table</a>
        </div>
      </div>

    </div>
  </div>
</div>

<footer class="zomato-footer" style="text-align:center;padding:30px;color:#64748B;font-size:13px;">
  <p>© 2026 Cravingo Table Reservations. All rights reserved.</p>
</footer>

<div class="toast" id="toastBox"></div>

<script>
let currentBookings = [];

async function loadBookings() {
  const subtitle = document.getElementById('pageSubtitle');
  let localList = JSON.parse(localStorage.getItem('tableBookings') || '[]');

  // Fetch live bookings from Supabase
  try {
    const res = await fetch('../../php/get_table_bookings.php');
    const data = await res.json();
    if (data.success && Array.isArray(data.bookings)) {
      currentBookings = data.bookings;
    } else {
      currentBookings = localList;
    }
  } catch (e) {
    console.warn('Backend bookings fetch note:', e);
    currentBookings = localList;
  }

  if (!currentBookings || currentBookings.length === 0) {
    document.getElementById('emptyState').style.display = 'block';
    document.getElementById('bookingsContent').style.display = 'none';
    subtitle.textContent = 'No bookings found.';
    return;
  }

  document.getElementById('emptyState').style.display = 'none';
  document.getElementById('bookingsContent').style.display = 'block';
  subtitle.textContent = currentBookings.length + ' booking' + (currentBookings.length > 1 ? 's' : '') + ' found';

  // Render cards
  const list = document.getElementById('bookingsList');
  list.innerHTML = currentBookings.map(b => {
    const bId = b.booking_id || b.id || 'N/A';
    const status = (b.status || 'pending').toLowerCase();
    const restName = b.restaurant_name || b.restaurant || 'Grand Cravingo Hotel';
    const dateStr = b.booking_date || b.date;
    const timeStr = b.booking_time || b.time || '19:00';
    const tableType = b.table_type || b.table || 'Standard Table';
    const guests = b.guests || (b.guest_count ? b.guest_count + ' Guests' : '2 Guests');
    const custName = b.customer_name || b.name || 'Guest';
    const custPhone = b.customer_phone || b.phone || '—';
    const specialReq = b.special_requests || b.special_request || '';
    const rejectionReason = b.rejection_reason || 'Restaurant is unable to accommodate this slot.';

    // Accent & Badge configuration
    let accentCls = 'accent-pending';
    let badgeCls  = 'status-pending';
    let badgeText = '⏳ Pending Approval';
    let rightActionHtml = '';

    if (status === 'confirmed') {
        accentCls = 'accent-confirmed';
        badgeCls  = 'status-confirmed';
        badgeText = '✓ Confirmed';
    } else if (status === 'rejected') {
        accentCls = 'accent-rejected';
        badgeCls  = 'status-rejected';
        badgeText = '✗ Rejected';
    } else if (status === 'cancelled') {
        accentCls = 'accent-cancelled';
        badgeCls  = 'status-cancelled';
        badgeText = 'Cancelled';
    }

    if (status === 'pending') {
        rightActionHtml = `<button class="btn-cancel" onclick="cancelUserBooking('${bId}')">Cancel Booking</button>`;
    }

    // Rejection details alert
    let rejectionBlockHtml = '';
    if (status === 'rejected') {
        rejectionBlockHtml = `
            <div class="rejection-alert">
                <div class="rejection-text">
                    <h4>✗ Booking Rejected</h4>
                    <p><strong>Restaurant:</strong> ${escapeHtml(restName)}</p>
                    <p style="margin-top:2px;"><strong>Reason:</strong> ${escapeHtml(rejectionReason)}</p>
                </div>
                <div>
                    <a href="index.php" class="btn-rebook">🔄 Book Another Available Slot</a>
                </div>
            </div>
        `;
    }

    return `
      <div class="booking-card" id="card-${bId}">
        <div class="card-accent ${accentCls}"></div>
        <div class="card-body">
          <div class="card-left">
            <h3>🍽️ ${escapeHtml(restName)}</h3>
            <div class="detail-row">
              <div class="detail-item">📅 Date: <span>${formatDate(dateStr)}</span></div>
              <div class="detail-item">⏰ Time: <span>${escapeHtml(timeStr)}</span></div>
            </div>
            <div class="detail-row">
              <div class="detail-item">🪑 Table: <span>${escapeHtml(tableType)}</span></div>
              <div class="detail-item">👥 Guests: <span>${escapeHtml(guests)}</span></div>
            </div>
            <div class="detail-row">
              <div class="detail-item">👤 Name: <span>${escapeHtml(custName)}</span></div>
              <div class="detail-item">📞 Phone: <span>${escapeHtml(custPhone)}</span></div>
            </div>
            ${specialReq ? `<div style="font-size:12.5px;color:#475569;margin-top:6px;">📝 <strong>Special Request:</strong> ${escapeHtml(specialReq)}</div>` : ''}
            <div class="booking-id">Booking ID: ${escapeHtml(bId)}</div>
          </div>
          <div class="card-right">
            <span class="badge-status ${badgeCls}">${badgeText}</span>
            ${rightActionHtml}
          </div>
          ${rejectionBlockHtml}
        </div>
      </div>
    `;
  }).join('');

  // Update Summary numbers
  const pendingCount   = currentBookings.filter(b => (b.status || 'pending').toLowerCase() === 'pending').length;
  const confirmedCount = currentBookings.filter(b => (b.status || '').toLowerCase() === 'confirmed').length;
  const rejectedCount  = currentBookings.filter(b => (b.status || '').toLowerCase() === 'rejected').length;

  document.getElementById('sumTotal').textContent     = currentBookings.length;
  document.getElementById('sumPending').textContent   = pendingCount;
  document.getElementById('sumConfirmed').textContent = confirmedCount;
  document.getElementById('sumRejected').textContent  = rejectedCount;
}

function formatDate(d) {
  if (!d) return '—';
  const dt = new Date(d);
  return dt.toLocaleDateString('en-IN', { day: 'numeric', month: 'long', year: 'numeric' });
}

async function cancelUserBooking(id) {
  if (!confirm('Are you sure you want to cancel this pending booking?')) {
    return;
  }

  try {
    const res = await fetch('../../php/update_table_booking_status.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        booking_id: id,
        status: 'cancelled'
      })
    });
    const data = await res.json();
    if (data.success) {
      showToast('Booking has been cancelled.');
      // Also update localStorage
      let localList = JSON.parse(localStorage.getItem('tableBookings') || '[]');
      localList = localList.map(b => (b.id === id ? { ...b, status: 'cancelled' } : b));
      localStorage.setItem('tableBookings', JSON.stringify(localList));
      loadBookings();
    } else {
      alert(data.message || 'Could not cancel booking.');
    }
  } catch (e) {
    alert('Server error while cancelling. Please try again.');
  }
}

function showToast(msg) {
  const t = document.getElementById('toastBox');
  t.textContent = msg;
  t.style.display = 'block';
  setTimeout(() => { t.style.display = 'none'; }, 3000);
}

function escapeHtml(str) {
  if (!str) return '';
  return String(str).replace(/[&<>"']/g, function(m) {
    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
  });
}

loadBookings();
</script>
</body>
</html>
