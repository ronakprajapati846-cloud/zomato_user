<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>The Gourmet Kitchen - Book a Table</title>
<link rel="stylesheet" href="../zomato-common.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
body{background:#f8f8f8;}
nav{background:white;padding:14px 40px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 8px rgba(0,0,0,0.08);}
nav h1{font-size:26px;color:#e23744;margin:0;}
nav a{color:#555;text-decoration:none;font-size:14px;}
.hero{background:linear-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.5)),url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=1200');background-size:cover;background-position:center;padding:55px 40px;color:white;text-align:center;}
.hero h2{font-size:36px;margin-bottom:8px;}
.hero p{font-size:16px;opacity:0.9;}
.layout{display:flex;gap:30px;padding:35px 40px;max-width:1200px;margin:auto;flex-wrap:wrap;}
.seating-box{flex:1.4;min-width:320px;background:white;border-radius:16px;padding:28px;box-shadow:0 3px 15px rgba(0,0,0,0.08);}
.seating-box h3{font-size:18px;margin-bottom:6px;color:#1c1c1c;}
.seating-box p{font-size:13px;color:#999;margin-bottom:20px;}
.legend{display:flex;gap:18px;margin-bottom:18px;flex-wrap:wrap;}
.legend-item{display:flex;align-items:center;gap:6px;font-size:13px;color:#555;}
.dot{width:14px;height:14px;border-radius:3px;}
.dot.avail{background:#27ae60;}
.dot.booked{background:#e23744;}
.dot.selected{background:#3498db;}

/* Fine Dining — Rectangular hall layout */
.floor{background:#f5f0e8;border-radius:12px;padding:20px;position:relative;min-height:340px;}
.floor-label{text-align:center;font-size:12px;color:#999;margin-bottom:14px;text-transform:uppercase;letter-spacing:1px;}
.tables-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;}
.table{border-radius:8px;padding:12px 8px;text-align:center;cursor:pointer;transition:0.2s;border:2px solid transparent;font-size:12px;font-weight:600;}
.table.avail{background:#d4edda;color:#155724;border-color:#b2dfdb;}
.table.booked{background:#f8d7da;color:#721c24;border-color:#f5c6cb;cursor:not-allowed;opacity:0.7;}
.table.selected{background:#d0e8ff;color:#0c5460;border-color:#3498db;}
.table:hover:not(.booked){transform:scale(1.05);}
.table .seats{font-size:10px;color:inherit;opacity:0.8;margin-top:3px;}

/* Private dining row */
.private-row{display:flex;gap:14px;margin-top:14px;justify-content:center;}
.table.private{border-radius:50%;width:70px;height:70px;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:0;}

.form-box{flex:1;min-width:280px;background:white;border-radius:16px;padding:28px;box-shadow:0 3px 15px rgba(0,0,0,0.08);}
.form-box h3{font-size:18px;margin-bottom:20px;color:#1c1c1c;}
label{font-size:13px;font-weight:600;color:#444;display:block;margin-bottom:5px;}
input,select{width:100%;padding:11px 14px;border:1.5px solid #ddd;border-radius:9px;font-size:14px;outline:none;margin-bottom:16px;box-sizing:border-box;}
input:focus,select:focus{border-color:#e23744;}
.selected-info{background:#f0f8ff;border-radius:10px;padding:14px;margin-bottom:16px;font-size:14px;color:#555;min-height:48px;}
.btn-confirm{width:100%;padding:14px;background:#e23744;color:white;border:none;border-radius:10px;font-size:16px;font-weight:700;cursor:pointer;}
.btn-confirm:hover{background:#c0392b;}
.toast{position:fixed;bottom:28px;left:50%;transform:translateX(-50%);background:#1c1c1c;color:white;padding:13px 28px;border-radius:30px;font-size:14px;z-index:9999;display:none;}
</style>
</head>
<body>
<nav class="zomato-header">
  <a href="../cravingo-index.php" class="zomato-logo">Cravingo Bite Rush</a>
  <div class="header-right">
    <a href="../cravingo-account.php" class="header-link header-btn">👤 My Account</a>
    <a href="index.php" class="header-link">← All Restaurants</a>
    <a href="../cravingo-login.php" class="header-link">Login</a>
  </div>
</nav>

<div class="hero">
  <h2>The Gourmet Kitchen</h2>
  <p>Fine Dining · Italian, Continental, European · ₹2,500 for two · ★ 4.5</p>
</div>

<div class="layout">
  <!-- Seating Map -->
  <div class="seating-box">
    <h3>🪑 Select Your Table</h3>
    <p>Classic rectangular hall — 4 columns, window & center seating</p>
    <div class="legend">
      <div class="legend-item"><div class="dot avail"></div> Available</div>
      <div class="legend-item"><div class="dot booked"></div> Booked</div>
      <div class="legend-item"><div class="dot selected"></div> Selected</div>
    </div>
    <div class="floor">
      <div class="floor-label">🪟 Window Side &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 🚪 Entrance</div>
      <div class="tables-grid" id="tablesGrid"></div>
      <div style="text-align:center;margin-top:16px;font-size:12px;color:#bbb;">— Private Dining Room —</div>
      <div class="private-row" id="privateRow"></div>
    </div>
  </div>

  <!-- Booking Form -->
  <div class="form-box">
    <h3>📋 Booking Details</h3>
    <label>Your Name</label>
    <input type="text" id="bName" placeholder="Full Name">
    <label>Phone Number</label>
    <input type="tel" id="bPhone" placeholder="+91 XXXXX XXXXX">
    <label>Date</label>
    <input type="date" id="bDate">
    <label>Time Slot</label>
    <select id="bTime">
      <option value="">Select time</option>
      <option>12:00 PM</option><option>1:00 PM</option><option>2:00 PM</option>
      <option>7:00 PM</option><option>8:00 PM</option><option>9:00 PM</option>
    </select>
    <label>Guests</label>
    <select id="bGuests">
      <option>1 Person</option><option>2 People</option><option>3 People</option>
      <option>4 People</option><option>5 People</option><option>6+ People</option>
    </select>
    <div class="selected-info" id="selectedInfo">No table selected yet. Click a table above.</div>
    <button class="btn-confirm" onclick="confirmBooking()">Confirm Booking</button>
  </div>
</div>

<footer class="zomato-footer">
  <p>© 2026 Cravingo Table Bookings. All rights reserved.</p>
</footer>

<script src="../zomato-common.js"></script>
<script>
const tables = [
  {id:'T1',label:'Table 1',seats:'2 seats',status:'avail'},
  {id:'T2',label:'Table 2',seats:'2 seats',status:'avail'},
  {id:'T3',label:'Table 3',seats:'4 seats',status:'avail'},
  {id:'T4',label:'Table 4',seats:'4 seats',status:'avail'},
  {id:'T5',label:'Table 5',seats:'2 seats',status:'avail'},
  {id:'T6',label:'Table 6',seats:'2 seats',status:'avail'},
  {id:'T7',label:'Table 7',seats:'4 seats',status:'avail'},
  {id:'T8',label:'Table 8',seats:'4 seats',status:'avail'},
  {id:'T9',label:'Table 9',seats:'6 seats',status:'avail'},
  {id:'T10',label:'Table 10',seats:'6 seats',status:'avail'},
  {id:'T11',label:'Table 11',seats:'4 seats',status:'avail'},
  {id:'T12',label:'Table 12',seats:'4 seats',status:'avail'},
];
const privateTables = [
  {id:'P1',label:'VIP 1',seats:'8 seats',status:'avail'},
  {id:'P2',label:'VIP 2',seats:'8 seats',status:'avail'},
  {id:'P3',label:'VIP 3',seats:'10 seats',status:'avail'},
];

let selected = null;

function renderTables() {
  const grid = document.getElementById('tablesGrid');
  grid.innerHTML = tables.map(t => `
    <div class="table ${t.status}" id="${t.id}" onclick="selectTable('${t.id}','${t.label}','${t.seats}')">
      ${t.label}<div class="seats">${t.seats}</div>
    </div>`).join('');
  const pr = document.getElementById('privateRow');
  pr.innerHTML = privateTables.map(t => `
    <div class="table private ${t.status}" id="${t.id}" onclick="selectTable('${t.id}','${t.label}','${t.seats}')">
      ${t.label}<div class="seats">${t.seats}</div>
    </div>`).join('');
}

function selectTable(id, label, seats) {
  const all = [...tables, ...privateTables];
  const t = all.find(x => x.id === id);
  if (t.status === 'booked') return;
  if (selected) {
    const prev = document.getElementById(selected);
    if (prev) { const orig = all.find(x=>x.id===selected); prev.className = 'table ' + (orig.id.startsWith('P') ? 'private ' : '') + orig.status; }
  }
  selected = id;
  document.getElementById(id).classList.add('selected');
  const maxSeats = parseInt(seats);
  document.getElementById('selectedInfo').innerHTML = `✅ <strong>${label}</strong> selected — ${seats} (max ${maxSeats} guests)`;
  updateGuestsDropdown(maxSeats);
}

function updateGuestsDropdown(max) {
  const sel = document.getElementById('bGuests');
  const all = [1,2,3,4,5,6,7,8,9,10];
  sel.innerHTML = all.filter(n => n <= max).map(n => `<option>${n} ${n===1?'Person':'People'}</option>`).join('');
}

async function confirmBooking(){
  const name=document.getElementById('bName').value.trim(),phone=document.getElementById('bPhone').value.trim(),date=document.getElementById('bDate').value,time=document.getElementById('bTime').value;
  if(!name||!phone||!date||!time){showToast('⚠️ Please fill all fields');return;}
  if(!selected){showToast('⚠️ Please select a table');return;}
  const t=tables.find(x=>x.id===selected)||privateTables.find(x=>x.id===selected);
  const guests=parseInt(document.getElementById('bGuests').value);
  const maxSeats=parseInt(t?t.seats:99);
  if(guests>maxSeats){showToast(`⚠️ This table has only ${maxSeats} seats!`);return;}
  const bookingId = 'BK' + Date.now();
  const guestVal  = document.getElementById('bGuests').value;
  const bookingData = {
    id: bookingId,
    restaurant: 'The Gourmet Kitchen',
    table: selected,
    seats: t ? t.seats : '—',
    name: name,
    phone: phone,
    date: date,
    time: time,
    guests: guestVal
  };
  const bookings=JSON.parse(localStorage.getItem('tableBookings')||'[]');
  bookings.push(bookingData);
  localStorage.setItem('tableBookings',JSON.stringify(bookings));

  try {
    showToast('Saving to Cloud Firestore...');
    await fetch('../save_table_booking.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(bookingData)
    });
  } catch(e) {
    console.warn('Firestore note:', e);
  }
  window.location.href='my-bookings.php';
}

renderTables();
</script>
</body>
</html>
