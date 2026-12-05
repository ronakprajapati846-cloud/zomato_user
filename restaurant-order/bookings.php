<?php
/**
 * restaurant-order/bookings.php
 * CRAVINGO — Restaurant Table Booking Approval & Rejection System
 * Full Restaurant Partner Portal for managing table reservations.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['restaurant'])) {
    $_SESSION['restaurant'] = [
        'id'   => 'demo_pizza_palace',
        'name' => 'Pizza Palace',
        'email'=> 'restaurant@cravingo.com'
    ];
}
$restaurant = $_SESSION['restaurant'];
$restaurantName = $restaurant['name'] ?? 'Pizza Palace';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Table Bookings — Cravingo Restaurant Partner</title>

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<link rel="stylesheet" href="../zomato-common.css">

<style>
:root {
    --bg:          #F8FAFC;
    --panel:       #FFFFFF;
    --panel2:      #F1F5F9;
    --border:      #E5E7EB;
    --text:        #172033;
    --muted:       #64748B;
    --primary:     #FF4057;
    --primary2:    #FF6B7A;
    --green:       #10B981;
    --green-bg:    #ECFDF5;
    --amber:       #F59E0B;
    --amber-bg:    #FFFBEB;
    --red:         #EF4444;
    --red-bg:      #FEF2F2;
    --blue:        #3B82F6;
    --blue-bg:     #EFF6FF;
    --gray-bg:     #F3F4F6;
    --shadow:      0 4px 14px rgba(0,0,0,0.06);
    --radius:      12px;
}

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    background: var(--bg);
    color: var(--text);
    font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
    min-height: 100vh;
    display: flex;
}

/* SIDEBAR */
.sidebar {
    width: 250px;
    background: var(--panel);
    border-right: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    padding: 24px 16px;
    position: sticky;
    top: 0;
    height: 100vh;
    flex-shrink: 0;
}
.sidebar-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0 10px 22px;
    border-bottom: 1px solid var(--border);
    margin-bottom: 20px;
}
.brand-icon {
    width: 42px; height: 42px;
    background: linear-gradient(135deg, var(--primary), var(--primary2));
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px; color: #fff;
}
.brand-title { font-size: 19px; font-weight: 900; color: var(--primary); letter-spacing: -0.5px; }
.brand-sub { font-size: 10.5px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 1px; }

.nav-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    border-radius: 10px;
    color: #475569;
    text-decoration: none;
    font-weight: 700;
    font-size: 14px;
    margin-bottom: 5px;
    transition: all 0.2s;
}
.nav-link:hover {
    background: #FFF1F2;
    color: var(--primary);
}
.nav-link.active {
    background: linear-gradient(135deg, var(--primary), var(--primary2));
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(255,64,87,0.3);
}
.sidebar-spacer { flex: 1; }

/* MAIN CONTENT */
.main-wrapper {
    flex: 1;
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.topbar {
    background: var(--panel);
    border-bottom: 1px solid var(--border);
    padding: 16px 36px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 100;
}
.topbar-left h2 { font-size: 22px; font-weight: 900; color: var(--text); }
.topbar-left p { font-size: 13px; color: var(--muted); font-weight: 500; }
.restaurant-pill {
    background: #FFF1F2;
    border: 1px solid rgba(255,64,87,0.25);
    color: var(--primary);
    padding: 8px 16px;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.dot-live {
    width: 8px; height: 8px; border-radius: 50%; background: #10B981;
    box-shadow: 0 0 0 3px rgba(16,185,129,0.25);
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0% { transform: scale(0.95); opacity: 0.8; }
    50% { transform: scale(1.15); opacity: 1; }
    100% { transform: scale(0.95); opacity: 0.8; }
}

.content-body {
    padding: 30px 36px 60px;
    max-width: 1300px;
}

/* STATS ROW */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
    margin-bottom: 25px;
}
.stat-card {
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 18px 20px;
    box-shadow: var(--shadow);
    display: flex;
    align-items: center;
    gap: 16px;
}
.stat-icon {
    width: 48px; height: 48px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px;
}
.stat-icon.orange { background: var(--amber-bg); color: var(--amber); }
.stat-icon.green  { background: var(--green-bg); color: var(--green); }
.stat-icon.red    { background: var(--red-bg); color: var(--red); }
.stat-icon.blue   { background: var(--blue-bg); color: var(--blue); }
.stat-val { font-size: 24px; font-weight: 900; line-height: 1; }
.stat-lbl { font-size: 12px; color: var(--muted); font-weight: 700; text-transform: uppercase; margin-top: 4px; }

/* FILTERS BAR */
.controls-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 14px;
    margin-bottom: 20px;
}
.tab-pills {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}
.tab-pill {
    background: var(--panel);
    border: 1.5px solid var(--border);
    padding: 8px 18px;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 700;
    color: #475569;
    cursor: pointer;
    transition: 0.2s;
}
.tab-pill.active, .tab-pill:hover {
    background: var(--primary);
    border-color: var(--primary);
    color: #ffffff;
}
.btn-refresh {
    background: var(--panel);
    border: 1.5px solid var(--border);
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: 0.2s;
}
.btn-refresh:hover { border-color: var(--primary); color: var(--primary); }

/* TABLE CARD */
.table-container {
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 16px;
    box-shadow: var(--shadow);
    overflow: hidden;
}
.booking-tbl {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    font-size: 13.5px;
}
.booking-tbl th {
    background: #F8FAFC;
    padding: 14px 18px;
    font-size: 12px;
    font-weight: 800;
    color: #64748B;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 1px solid var(--border);
}
.booking-tbl td {
    padding: 16px 18px;
    border-bottom: 1px solid #F1F5F9;
    vertical-align: middle;
}
.booking-tbl tr:last-child td { border-bottom: none; }
.booking-tbl tr:hover { background: #FAFAFA; }

.id-badge {
    font-family: monospace;
    font-weight: 700;
    background: #F1F5F9;
    padding: 4px 8px;
    border-radius: 6px;
    color: #0F172A;
    font-size: 12px;
}
.cust-name { font-weight: 800; color: #0F172A; font-size: 14px; }
.cust-phone { font-size: 12px; color: #64748B; margin-top: 2px; }
.slot-badge {
    display: inline-block;
    background: #F8FAFC;
    border: 1px solid var(--border);
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    color: #334155;
}
.guest-pill {
    background: #FEF3C7;
    color: #B45309;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 800;
    display: inline-block;
}

/* STATUS BADGES */
.badge-status {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 11.5px;
    font-weight: 800;
    text-transform: uppercase;
    display: inline-block;
    letter-spacing: 0.5px;
}
.status-pending   { background: #FFFBEB; color: #D97706; border: 1px solid #FDE68A; }
.status-confirmed { background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; }
.status-rejected  { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }
.status-cancelled { background: #F3F4F6; color: #6B7280; border: 1px solid #E5E7EB; }

/* ACTION BUTTONS */
.action-group {
    display: flex;
    gap: 8px;
    align-items: center;
}
.btn-action {
    padding: 7px 14px;
    border-radius: 8px;
    font-size: 12.5px;
    font-weight: 800;
    border: none;
    cursor: pointer;
    transition: 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.btn-confirm {
    background: #10B981;
    color: #ffffff;
}
.btn-confirm:hover { background: #059669; box-shadow: 0 4px 12px rgba(16,185,129,0.3); }

.btn-reject {
    background: #ffffff;
    color: #EF4444;
    border: 1.5px solid #EF4444;
}
.btn-reject:hover { background: #FEF2F2; }

/* REJECTION REASON MODAL */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    padding: 20px;
}
.modal-card {
    background: #ffffff;
    border-radius: 20px;
    max-width: 500px;
    width: 100%;
    padding: 28px 32px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    animation: slideUp 0.25s ease-out;
}
@keyframes slideUp {
    from { opacity: 0; transform: translateY(16px); }
    to { opacity: 1; transform: translateY(0); }
}
.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
    border-bottom: 1px solid var(--border);
    padding-bottom: 14px;
}
.modal-header h3 { font-size: 19px; font-weight: 900; color: #1E293B; }
.btn-close-modal {
    background: none; border: none; font-size: 20px; cursor: pointer; color: #94A3B8;
}
.reason-option {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 10px 12px;
    border: 1.5px solid #E2E8F0;
    border-radius: 10px;
    margin-bottom: 10px;
    cursor: pointer;
    transition: 0.15s;
}
.reason-option:hover { border-color: #EF4444; background: #FFF5F5; }
.reason-option input[type="radio"] { margin-top: 3px; accent-color: #EF4444; }
.reason-label { font-size: 13.5px; font-weight: 600; color: #1E293B; cursor: pointer; }

.custom-reason-box {
    margin-top: 10px;
    display: none;
}
.custom-reason-box textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1.5px solid #CBD5E1;
    border-radius: 8px;
    font-size: 13px;
    font-family: inherit;
    resize: vertical;
    outline: none;
}
.custom-reason-box textarea:focus { border-color: #EF4444; }

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 20px;
}

/* EMPTY STATE */
.empty-box {
    padding: 60px 20px;
    text-align: center;
    color: var(--muted);
}
.empty-box .icon { font-size: 45px; margin-bottom: 10px; }
.empty-box h4 { font-size: 18px; color: var(--text); font-weight: 800; margin-bottom: 4px; }
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">🍕</div>
        <div>
            <div class="brand-title">CRAVINGO</div>
            <div class="brand-sub">Restaurant Partner</div>
        </div>
    </div>

    <a href="dashboard.php" class="nav-link">
        <span>📊</span> Dashboard
    </a>
    <a href="orders.php" class="nav-link">
        <span>📋</span> Orders
    </a>
    <a href="bookings.php" class="nav-link active">
        <span>🪑</span> Table Bookings
    </a>
    <a href="menu.php" class="nav-link">
        <span>🍽️</span> Menu
    </a>
    <a href="earnings.php" class="nav-link">
        <span>💰</span> Earnings
    </a>
    <a href="profile.php" class="nav-link">
        <span>🏪</span> Profile
    </a>
    <a href="reviews.php" class="nav-link">
        <span>⭐</span> Reviews
    </a>

    <div class="sidebar-spacer"></div>

    <a href="index.php" class="nav-link" style="color:#EF4444;">
        <span>🚪</span> Logout
    </a>
</aside>

<!-- MAIN WRAPPER -->
<div class="main-wrapper">

    <!-- TOPBAR -->
    <header class="topbar">
        <div class="topbar-left">
            <h2>Table Booking Approval System 🪑</h2>
            <p>Approve, reject, or manage table reservations for your restaurant</p>
        </div>
        <div>
            <div class="restaurant-pill">
                <span class="dot-live"></span>
                <span id="topRestName"><?= htmlspecialchars($restaurantName) ?></span>
            </div>
        </div>
    </header>

    <!-- CONTENT BODY -->
    <main class="content-body">

        <!-- STAT CARDS -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon orange">⏳</div>
                <div>
                    <div class="stat-val" id="countPending">0</div>
                    <div class="stat-lbl">Pending Approval</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">✓</div>
                <div>
                    <div class="stat-val" id="countConfirmed">0</div>
                    <div class="stat-lbl">Confirmed Bookings</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon red">✗</div>
                <div>
                    <div class="stat-val" id="countRejected">0</div>
                    <div class="stat-lbl">Rejected Bookings</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue">📅</div>
                <div>
                    <div class="stat-val" id="countTotal">0</div>
                    <div class="stat-lbl">Total Bookings</div>
                </div>
            </div>
        </div>

        <!-- CONTROLS & FILTER TABS -->
        <div class="controls-bar">
            <div class="tab-pills">
                <button class="tab-pill active" onclick="setFilter('all', this)">All Bookings</button>
                <button class="tab-pill" onclick="setFilter('pending', this)">Pending (<span id="pillPendingCount">0</span>)</button>
                <button class="tab-pill" onclick="setFilter('confirmed', this)">Confirmed</button>
                <button class="tab-pill" onclick="setFilter('rejected', this)">Rejected</button>
                <button class="tab-pill" onclick="setFilter('cancelled', this)">Cancelled</button>
            </div>
            <button class="btn-refresh" onclick="fetchBookings()">
                <span>🔄</span> Refresh
            </button>
        </div>

        <!-- BOOKINGS TABLE -->
        <div class="table-container">
            <table class="booking-tbl">
                <thead>
                    <tr>
                        <th style="width:65px;text-align:center;">Sr. No.</th>
                        <th>Booking ID</th>
                        <th>Customer Details</th>
                        <th>Date &amp; Time</th>
                        <th>Table &amp; Guests</th>
                        <th>Special Request</th>
                        <th>Status</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody id="bookingsTbody">
                    <tr>
                        <td colspan="8" style="text-align:center;padding:40px;color:#94a3b8;">
                            Loading restaurant table bookings...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </main>
</div>

<!-- REJECTION REASON MODAL -->
<div class="modal-overlay" id="rejectModal">
    <div class="modal-card">
        <div class="modal-header">
            <h3>Reject Table Booking ✗</h3>
            <button class="btn-close-modal" onclick="closeRejectModal()">&times;</button>
        </div>

        <p style="font-size:13px;color:#64748B;margin-bottom:14px;">
            Please select a mandatory reason for rejecting Booking <strong id="modalBookingId"></strong>. This reason will be displayed directly to the customer in their account.
        </p>

        <form id="rejectForm" onsubmit="submitRejection(event)">
            <input type="hidden" id="targetBookingId" value="">

            <label class="reason-option">
                <input type="radio" name="reason" value="No table available." checked onclick="toggleCustomReason(false)">
                <span class="reason-label">1. No table available.</span>
            </label>

            <label class="reason-option">
                <input type="radio" name="reason" value="Restaurant is fully booked." onclick="toggleCustomReason(false)">
                <span class="reason-label">2. Restaurant is fully booked.</span>
            </label>

            <label class="reason-option">
                <input type="radio" name="reason" value="Restaurant is closed." onclick="toggleCustomReason(false)">
                <span class="reason-label">3. Restaurant is closed.</span>
            </label>

            <label class="reason-option">
                <input type="radio" name="reason" value="Selected time slot is unavailable." onclick="toggleCustomReason(false)">
                <span class="reason-label">4. Selected time slot is unavailable.</span>
            </label>

            <label class="reason-option">
                <input type="radio" name="reason" value="Unable to accommodate guests." onclick="toggleCustomReason(false)">
                <span class="reason-label">5. Unable to accommodate guests.</span>
            </label>

            <label class="reason-option">
                <input type="radio" name="reason" value="Other" onclick="toggleCustomReason(true)">
                <span class="reason-label">6. Other reason.</span>
            </label>

            <div class="custom-reason-box" id="customReasonBox">
                <textarea id="customReasonText" rows="3" placeholder="Explain the specific reason for rejecting this booking..."></textarea>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-action" style="background:#F1F5F9;color:#475569;" onclick="closeRejectModal()">Cancel</button>
                <button type="submit" class="btn-action btn-reject" id="btnConfirmReject">Confirm Rejection</button>
            </div>
        </form>
    </div>
</div>

<script>
const CURRENT_RESTAURANT = <?= json_encode($restaurantName) ?>;
let allBookings = [];
let currentFilter = 'all';

async function fetchBookings() {
    try {
        const url = `../php/get_table_bookings.php?restaurant=${encodeURIComponent(CURRENT_RESTAURANT)}`;
        const res = await fetch(url);
        const data = await res.json();

        if (data.success && Array.isArray(data.bookings)) {
            allBookings = data.bookings;
        } else {
            allBookings = [];
        }

        renderBookings();
        updateStats();

    } catch (e) {
        console.error('Failed to load bookings:', e);
        document.getElementById('bookingsTbody').innerHTML = `
            <tr>
                <td colspan="8" style="text-align:center;padding:30px;color:#EF4444;">
                    Failed to connect to bookings backend. Please verify XAMPP &amp; Supabase.
                </td>
            </tr>`;
    }
}

function updateStats() {
    const pending   = allBookings.filter(b => (b.status || 'pending').toLowerCase() === 'pending').length;
    const confirmed = allBookings.filter(b => (b.status || '').toLowerCase() === 'confirmed').length;
    const rejected  = allBookings.filter(b => (b.status || '').toLowerCase() === 'rejected').length;

    document.getElementById('countPending').textContent   = pending;
    document.getElementById('countConfirmed').textContent = confirmed;
    document.getElementById('countRejected').textContent  = rejected;
    document.getElementById('countTotal').textContent     = allBookings.length;
    document.getElementById('pillPendingCount').textContent = pending;
}

function setFilter(filter, btn) {
    currentFilter = filter;
    document.querySelectorAll('.tab-pill').forEach(p => p.classList.remove('active'));
    if (btn) btn.classList.add('active');
    renderBookings();
}

function renderBookings() {
    const tbody = document.getElementById('bookingsTbody');
    let filtered = allBookings;

    if (currentFilter !== 'all') {
        filtered = allBookings.filter(b => (b.status || 'pending').toLowerCase() === currentFilter.toLowerCase());
    }

    if (filtered.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="8">
                    <div class="empty-box">
                        <div class="icon">🪑</div>
                        <h4>No bookings found</h4>
                        <p>No table reservations matching "${currentFilter}" filter.</p>
                    </div>
                </td>
            </tr>`;
        return;
    }

    tbody.innerHTML = filtered.map((b, idx) => {
        const srNo = idx + 1;
        const bId = b.booking_id || b.id || 'N/A';
        const status = (b.status || 'pending').toLowerCase();
        const custName = b.customer_name || b.name || 'Guest';
        const custPhone = b.customer_phone || b.phone || 'N/A';
        const custEmail = b.customer_email || b.email || '';
        const dateStr = b.booking_date || b.date || '—';
        const timeStr = b.booking_time || b.time || '—';
        const tableType = b.table_type || b.table || 'Standard Table';
        const guests = b.guests || (b.guest_count ? b.guest_count + ' Guests' : '2 Guests');
        const special = b.special_requests || b.special_request || '—';
        const rejectionReason = b.rejection_reason || '';

        // Status badge
        let badgeCls = 'status-pending';
        let badgeText = 'Pending';
        if (status === 'confirmed') {
            badgeCls = 'status-confirmed';
            badgeText = '✓ Confirmed';
        } else if (status === 'rejected') {
            badgeCls = 'status-rejected';
            badgeText = '✗ Rejected';
        } else if (status === 'cancelled') {
            badgeCls = 'status-cancelled';
            badgeText = 'Cancelled';
        }

        // Action buttons (Only show Approve / Reject if status is pending)
        let actionsHtml = '';
        if (status === 'pending') {
            actionsHtml = `
                <div class="action-group" style="justify-content:flex-end;">
                    <button class="btn-action btn-confirm" onclick="confirmBooking('${bId}')">
                        ✓ Confirm
                    </button>
                    <button class="btn-action btn-reject" onclick="openRejectModal('${bId}')">
                        ✗ Reject
                    </button>
                </div>
            `;
        } else if (status === 'rejected' && rejectionReason) {
            actionsHtml = `
                <div style="font-size:12px;color:#DC2626;font-weight:600;text-align:right;">
                    Reason: ${escapeHtml(rejectionReason)}
                </div>
            `;
        } else {
            actionsHtml = `
                <div style="font-size:12px;color:#94A3B8;text-align:right;">
                    No action needed
                </div>
            `;
        }

        return `
            <tr>
                <td style="font-weight:700;color:#64748B;text-align:center;">
                    ${srNo}
                </td>
                <td>
                    <span class="id-badge">${escapeHtml(bId)}</span>
                </td>
                <td>
                    <div class="cust-name">${escapeHtml(custName)}</div>
                    <div class="cust-phone">📞 ${escapeHtml(custPhone)}</div>
                    ${custEmail ? `<div style="font-size:11px;color:#94A3B8;">✉️ ${escapeHtml(custEmail)}</div>` : ''}
                </td>
                <td>
                    <span class="slot-badge">📅 ${escapeHtml(dateStr)}</span>
                    <div style="margin-top:4px;"><span class="slot-badge">⏰ ${escapeHtml(timeStr)}</span></div>
                </td>
                <td>
                    <div style="font-weight:700;color:#1E293B;">🪑 ${escapeHtml(tableType)}</div>
                    <div style="margin-top:4px;"><span class="guest-pill">👥 ${escapeHtml(guests)}</span></div>
                </td>
                <td>
                    <div style="max-width:220px;font-size:12.5px;color:#475569;word-break:break-word;">
                        ${special !== '—' ? '📝 ' + escapeHtml(special) : '<span style="color:#CBD5E1;">None</span>'}
                    </div>
                </td>
                <td>
                    <span class="badge-status ${badgeCls}">${badgeText}</span>
                </td>
                <td style="text-align:right;">
                    ${actionsHtml}
                </td>
            </tr>
        `;
    }).join('');
}

// ── CONFIRM ACTION ─────────────────────────────────────────────
async function confirmBooking(bookingId) {
    if (!confirm(`Are you sure you want to CONFIRM table booking ${bookingId}? This will notify the customer.`)) {
        return;
    }

    try {
        const res = await fetch('../php/update_table_booking_status.php', {
            method: 'POST',
            credentials: 'include',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                booking_id: bookingId,
                status: 'confirmed',
                restaurant: CURRENT_RESTAURANT
            })
        });
        const data = await res.json();

        if (data.success) {
            alert(`✓ Table Booking ${bookingId} has been CONFIRMED!\nCustomer account has been updated.`);
            fetchBookings();
        } else {
            alert(`Error: ${data.message || 'Could not confirm booking'}`);
        }
    } catch (e) {
        alert('Server connection error. Please try again.');
    }
}

// ── REJECT MODAL & ACTION ──────────────────────────────────────
function openRejectModal(bookingId) {
    document.getElementById('targetBookingId').value = bookingId;
    document.getElementById('modalBookingId').textContent = bookingId;
    document.getElementById('rejectModal').style.display = 'flex';
}

function closeRejectModal() {
    document.getElementById('rejectModal').style.display = 'none';
    document.getElementById('rejectForm').reset();
    toggleCustomReason(false);
}

function toggleCustomReason(show) {
    const box = document.getElementById('customReasonBox');
    box.style.display = show ? 'block' : 'none';
    if (show) {
        document.getElementById('customReasonText').focus();
    }
}

async function submitRejection(e) {
    e.preventDefault();
    const bookingId = document.getElementById('targetBookingId').value;
    const selectedRadio = document.querySelector('input[name="reason"]:checked');
    let reason = selectedRadio ? selectedRadio.value : '';

    if (reason === 'Other') {
        const customText = document.getElementById('customReasonText').value.trim();
        if (!customText) {
            alert('Please enter a specific rejection reason in the text box.');
            document.getElementById('customReasonText').focus();
            return;
        }
        reason = customText;
    }

    if (!reason) {
        alert('Rejection reason is mandatory.');
        return;
    }

    const btn = document.getElementById('btnConfirmReject');
    btn.disabled = true;
    btn.textContent = 'Rejecting...';

    try {
        const res = await fetch('../php/update_table_booking_status.php', {
            method: 'POST',
            credentials: 'include',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                booking_id: bookingId,
                status: 'rejected',
                rejection_reason: reason,
                restaurant: CURRENT_RESTAURANT
            })
        });
        const data = await res.json();

        if (data.success) {
            closeRejectModal();
            alert(`✗ Table Booking ${bookingId} has been REJECTED.\nReason: "${reason}"`);
            fetchBookings();
        } else {
            alert(`Error: ${data.message || 'Could not reject booking'}`);
        }
    } catch (e) {
        alert('Server connection error. Please try again.');
    } finally {
        btn.disabled = false;
        btn.textContent = 'Confirm Rejection';
    }
}

function escapeHtml(str) {
    if (!str) return '';
    return String(str).replace(/[&<>"']/g, function(m) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
    });
}

// Initial fetch & 30s auto polling
fetchBookings();
setInterval(fetchBookings, 30000);
</script>

</body>
</html>

