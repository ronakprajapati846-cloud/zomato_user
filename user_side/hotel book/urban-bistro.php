<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Urban Bistro - Book a Table</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
body{background:#f8f8f8;}
nav{background:white;padding:14px 40px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 8px rgba(0,0,0,0.08);}
nav h1{font-size:26px;color:#e23744;margin:0;}nav a{color:#555;text-decoration:none;font-size:14px;}
.hero{background:linear-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.5)),url('https://images.unsplash.com/photo-1559339352-11d035aa65de?w=1200');background-size:cover;background-position:center;padding:55px 40px;color:white;text-align:center;}
.hero h2{font-size:36px;margin-bottom:8px;}.hero p{font-size:16px;opacity:0.9;}
.layout{display:flex;gap:30px;padding:35px 40px;max-width:1200px;margin:auto;flex-wrap:wrap;}
.seating-box{flex:1.4;min-width:320px;background:white;border-radius:16px;padding:28px;box-shadow:0 3px 15px rgba(0,0,0,0.08);}
.seating-box h3{font-size:18px;margin-bottom:6px;}.seating-box p{font-size:13px;color:#999;margin-bottom:20px;}
.legend{display:flex;gap:18px;margin-bottom:18px;flex-wrap:wrap;}
.legend-item{display:flex;align-items:center;gap:6px;font-size:13px;color:#555;}
.dot{width:14px;height:14px;border-radius:3px;}.dot.avail{background:#27ae60;}.dot.booked{background:#e23744;}.dot.selected{background:#3498db;}

/* Urban Bistro — Cafe counter + bar stools + small tables */
.floor{background:#faf7f2;border-radius:12px;padding:18px;min-height:360px;}
.counter{background:#8B4513;color:white;border-radius:10px;padding:12px;text-align:center;font-weight:700;font-size:13px;margin-bottom:16px;}
.stools-row{display:flex;gap:10px;justify-content:center;margin-bottom:18px;}
.stool{width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:11px;font-weight:700;border:2px solid transparent;transition:0.2s;}
.stool.avail{background:#d4edda;color:#155724;border-color:#b2dfdb;}
.stool.booked{background:#f8d7da;color:#721c24;border-color:#f5c6cb;cursor:not-allowed;opacity:0.7;}
.stool.selected{background:#d0e8ff;color:#0c5460;border-color:#3498db;}
.stool:hover:not(.booked){transform:scale(1.1);}
.divider{border:none;border-top:2px dashed #ddd;margin:14px 0;}
.tables-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;}
.table{border-radius:10px;padding:12px 8px;text-align:center;cursor:pointer;transition:0.2s;border:2px solid transparent;font-size:12px;font-weight:600;}
.table.avail{background:#d4edda;color:#155724;border-color:#b2dfdb;}
.table.booked{background:#f8d7da;color:#721c24;border-color:#f5c6cb;cursor:not-allowed;opacity:0.7;}
.table.selected{background:#d0e8ff;color:#0c5460;border-color:#3498db;}
.table:hover:not(.booked){transform:scale(1.04);}
.table .seats{font-size:10px;opacity:0.8;margin-top:3px;}

.form-box{flex:1;min-width:280px;background:white;border-radius:16px;padding:28px;box-shadow:0 3px 15px rgba(0,0,0,0.08);}
.form-box h3{font-size:18px;margin-bottom:20px;}
label{font-size:13px;font-weight:600;color:#444;display:block;margin-bottom:5px;}
input,select{width:100%;padding:11px 14px;border:1.5px solid #ddd;border-radius:9px;font-size:14px;outline:none;margin-bottom:16px;box-sizing:border-box;}
input:focus,select:focus{border-color:#e23744;}
.selected-info{background:#f0f8ff;border-radius:10px;padding:14px;margin-bottom:16px;font-size:14px;color:#555;min-height:48px;}
.btn-confirm{width:100%;padding:14px;background:#e23744;color:white;border:none;border-radius:10px;font-size:16px;font-weight:700;cursor:pointer;}
.toast{position:fixed;bottom:28px;left:50%;transform:translateX(-50%);background:#1c1c1c;color:white;padding:13px 28px;border-radius:30px;font-size:14px;z-index:9999;display:none;}
</style>
</head>
<body>
<nav><a href="../cravingo-index.php"><h1>Cravingo Bite Rush</h1></a><a href="index.php">← All Restaurants</a></nav>
<div class="hero"><h2>Urban Bistro</h2><p>Cafe · Continental, Italian, Desserts · ₹900 for two · ★ 4.2 · ☕ Great Coffee</p></div>
<div class="layout">
  <div class="seating-box">
    <h3>🪑 Select Your Seat</h3>
    <p>Cafe-style — bar counter stools + cozy small tables</p>
    <div class="legend">
      <div class="legend-item"><div class="dot avail"></div> Available</div>
      <div class="legend-item"><div class="dot booked"></div> Booked</div>
      <div class="legend-item"><div class="dot selected"></div> Selected</div>
    </div>
    <div class="floor">
      <div class="counter">☕ Coffee Bar Counter</div>
      <div class="stools-row" id="stoolsRow"></div>
      <hr class="divider">
      <div style="font-size:12px;color:#999;margin-bottom:10px;text-align:center;">Cafe Tables</div>
      <div class="tables-grid" id="tablesGrid"></div>
    </div>
  </div>
  <div class="form-box">
    <h3>📋 Booking Details</h3>
    <label>Your Name</label><input type="text" id="bName" placeholder="Full Name">
    <label>Phone Number</label><input type="tel" id="bPhone" placeholder="+91 XXXXX XXXXX">
    <label>Date</label><input type="date" id="bDate">
    <label>Time Slot</label>
    <select id="bTime"><option value="">Select time</option><option>9:00 AM</option><option>11:00 AM</option><option>1:00 PM</option><option>3:00 PM</option><option>6:00 PM</option><option>8:00 PM</option></select>
    <label>Guests</label>
    <select id="bGuests"><option>1 Person</option><option>2 People</option><option>3 People</option><option>4 People</option></select>
    <div class="selected-info" id="selectedInfo">No seat selected yet.</div>
    <button class="btn-confirm" onclick="confirmBooking()">Confirm Booking</button>
  </div>
</div>
<div class="toast" id="toast"></div>
<script>
const stools=[{id:'S1',status:'avail'},{id:'S2',status:'booked'},{id:'S3',status:'avail'},{id:'S4',status:'avail'},{id:'S5',status:'booked'},{id:'S6',status:'avail'},{id:'S7',status:'avail'},{id:'S8',status:'avail'}];
const tables=[{id:'T1',label:'Table 1',seats:'2',status:'avail'},{id:'T2',label:'Table 2',seats:'2',status:'booked'},{id:'T3',label:'Table 3',seats:'4',status:'avail'},{id:'T4',label:'Table 4',seats:'2',status:'avail'},{id:'T5',label:'Table 5',seats:'4',status:'avail'},{id:'T6',label:'Table 6',seats:'2',status:'booked'}];
let selected=null;
function flat(){return [...stools,...tables];}
function render(){
  document.getElementById('stoolsRow').innerHTML=stools.map(s=>`<div class="stool ${s.status}" id="${s.id}" onclick="selectTable('${s.id}')">${s.id}</div>`).join('');
  document.getElementById('tablesGrid').innerHTML=tables.map(t=>`<div class="table ${t.status}" id="${t.id}" onclick="selectTable('${t.id}')">${t.label}<div class="seats">${t.seats}p</div></div>`).join('');
}
function selectTable(id){
  const all=flat();const t=all.find(x=>x.id===id);if(t.status==='booked')return;
  if(selected){const o=all.find(x=>x.id===selected);const el=document.getElementById(selected);if(el)el.className=(o.id.startsWith('S')?'stool ':'table ')+o.status;}
  selected=id;document.getElementById(id).classList.add('selected');
  document.getElementById('selectedInfo').innerHTML=`✅ <strong>${id.startsWith('S')?'Bar Stool '+id:'Table '+id}</strong> selected`;
}
async function confirmBooking(){
  const name=document.getElementById('bName').value.trim(),phone=document.getElementById('bPhone').value.trim(),date=document.getElementById('bDate').value,time=document.getElementById('bTime').value;
  if(!name||!phone||!date||!time){showToast('⚠️ Please fill all fields');return;}
  if(!selected){showToast('⚠️ Please select a seat');return;}
  const t=flat().find(x=>x.id===selected);
  const bookingId = 'BK' + Date.now();
  const guestVal  = document.getElementById('bGuests').value;
  const bookingData = {
    id: bookingId,
    restaurant: 'Urban Bistro',
    table: selected,
    seats: t ? '1' : '—',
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
function showToast(msg){const t=document.getElementById('toast');t.textContent=msg;t.style.display='block';setTimeout(()=>t.style.display='none',3500);}
render();
</script>
</body>
</html>
