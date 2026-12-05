<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Spice Garden - Book a Table</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
body{background:#f8f8f8;}
nav{background:white;padding:14px 40px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 8px rgba(0,0,0,0.08);}
nav h1{font-size:26px;color:#e23744;margin:0;}
nav a{color:#555;text-decoration:none;font-size:14px;}
.hero{background:linear-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.5)),url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=1200');background-size:cover;background-position:center;padding:55px 40px;color:white;text-align:center;}
.hero h2{font-size:36px;margin-bottom:8px;}
.hero p{font-size:16px;opacity:0.9;}
.layout{display:flex;gap:30px;padding:35px 40px;max-width:1200px;margin:auto;flex-wrap:wrap;}
.seating-box{flex:1.4;min-width:320px;background:white;border-radius:16px;padding:28px;box-shadow:0 3px 15px rgba(0,0,0,0.08);}
.seating-box h3{font-size:18px;margin-bottom:6px;}
.seating-box p{font-size:13px;color:#999;margin-bottom:20px;}
.legend{display:flex;gap:18px;margin-bottom:18px;flex-wrap:wrap;}
.legend-item{display:flex;align-items:center;gap:6px;font-size:13px;color:#555;}
.dot{width:14px;height:14px;border-radius:3px;}
.dot.avail{background:#27ae60;}.dot.booked{background:#e23744;}.dot.selected{background:#3498db;}

/* Spice Garden — U-shape / banquet style */
.floor{background:#fdf6ec;border-radius:12px;padding:20px;min-height:360px;}
.floor-label{text-align:center;font-size:12px;color:#999;margin-bottom:14px;text-transform:uppercase;letter-spacing:1px;}
.u-top{display:flex;gap:12px;justify-content:center;margin-bottom:20px;}
.u-sides{display:flex;justify-content:space-between;margin-bottom:20px;}
.u-left,.u-right{display:flex;flex-direction:column;gap:12px;}
.u-center{display:flex;align-items:center;justify-content:center;flex:1;margin:0 20px;}
.stage{background:#f39c12;color:white;border-radius:10px;padding:18px 30px;text-align:center;font-weight:700;font-size:14px;}
.u-bottom{display:flex;gap:12px;justify-content:center;}
.table{border-radius:8px;padding:10px 8px;text-align:center;cursor:pointer;transition:0.2s;border:2px solid transparent;font-size:12px;font-weight:600;min-width:72px;}
.table.avail{background:#d4edda;color:#155724;border-color:#b2dfdb;}
.table.booked{background:#f8d7da;color:#721c24;border-color:#f5c6cb;cursor:not-allowed;opacity:0.7;}
.table.selected{background:#d0e8ff;color:#0c5460;border-color:#3498db;}
.table:hover:not(.booked){transform:scale(1.05);}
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
<div class="hero">
  <h2>Spice Garden</h2>
  <p>Casual Dining · North Indian, Mughlai, Chinese · ₹1,200 for two · ★ 4.3 · 🎵 Live Music</p>
</div>
<div class="layout">
  <div class="seating-box">
    <h3>🪑 Select Your Table</h3>
    <p>U-shaped banquet layout — Live music stage at center</p>
    <div class="legend">
      <div class="legend-item"><div class="dot avail"></div> Available</div>
      <div class="legend-item"><div class="dot booked"></div> Booked</div>
      <div class="legend-item"><div class="dot selected"></div> Selected</div>
    </div>
    <div class="floor">
      <div class="floor-label">🎵 Live Music Stage</div>
      <div class="u-top" id="topRow"></div>
      <div class="u-sides">
        <div class="u-left" id="leftCol"></div>
        <div class="u-center"><div class="stage">🎸 Live Stage<br><span style="font-size:11px;font-weight:400;">Music 7–10 PM</span></div></div>
        <div class="u-right" id="rightCol"></div>
      </div>
      <div class="u-bottom" id="bottomRow"></div>
    </div>
  </div>
  <div class="form-box">
    <h3>📋 Booking Details</h3>
    <label>Your Name</label><input type="text" id="bName" placeholder="Full Name">
    <label>Phone Number</label><input type="tel" id="bPhone" placeholder="+91 XXXXX XXXXX">
    <label>Date</label><input type="date" id="bDate">
    <label>Time Slot</label>
    <select id="bTime">
      <option value="">Select time</option>
      <option>12:00 PM</option><option>1:00 PM</option><option>7:00 PM</option><option>8:00 PM</option><option>9:00 PM</option>
    </select>
    <label>Guests</label>
    <select id="bGuests"><option>1 Person</option><option>2 People</option><option>4 People</option><option>6+ People</option></select>
    <div class="selected-info" id="selectedInfo">No table selected yet.</div>
    <button class="btn-confirm" onclick="confirmBooking()">Confirm Booking</button>
  </div>
</div>
<div class="toast" id="toast"></div>
<script>
const allTables = {
  top:    [{id:'T1',label:'T1',seats:'4',status:'avail'},{id:'T2',label:'T2',seats:'4',status:'booked'},{id:'T3',label:'T3',seats:'4',status:'avail'},{id:'T4',label:'T4',seats:'4',status:'avail'}],
  left:   [{id:'L1',label:'L1',seats:'2',status:'avail'},{id:'L2',label:'L2',seats:'2',status:'booked'},{id:'L3',label:'L3',seats:'4',status:'avail'}],
  right:  [{id:'R1',label:'R1',seats:'2',status:'booked'},{id:'R2',label:'R2',seats:'2',status:'avail'},{id:'R3',label:'R3',seats:'4',status:'avail'}],
  bottom: [{id:'B1',label:'B1',seats:'6',status:'avail'},{id:'B2',label:'B2',seats:'6',status:'booked'},{id:'B3',label:'B3',seats:'6',status:'avail'}],
};
let selected = null;
function flat(){return [...allTables.top,...allTables.left,...allTables.right,...allTables.bottom];}
function tableHTML(t){return `<div class="table ${t.status}" id="${t.id}" onclick="selectTable('${t.id}')">${t.label}<div class="seats">${t.seats}p</div></div>`;}
function render(){
  document.getElementById('topRow').innerHTML = allTables.top.map(tableHTML).join('');
  document.getElementById('leftCol').innerHTML = allTables.left.map(tableHTML).join('');
  document.getElementById('rightCol').innerHTML = allTables.right.map(tableHTML).join('');
  document.getElementById('bottomRow').innerHTML = allTables.bottom.map(tableHTML).join('');
}
function selectTable(id){
  const all=flat();const t=all.find(x=>x.id===id);
  if(t.status==='booked')return;
  if(selected){const o=all.find(x=>x.id===selected);const el=document.getElementById(selected);if(el)el.className='table '+o.status;}
  selected=id;document.getElementById(id).classList.add('selected');
  document.getElementById('selectedInfo').innerHTML=`✅ <strong>Table ${id}</strong> — ${t.seats} persons (max ${t.seats})`;
  updateGuestsDropdown(parseInt(t.seats));
}
function updateGuestsDropdown(max){
  const sel=document.getElementById('bGuests');
  sel.innerHTML=[1,2,3,4,5,6,7,8].filter(n=>n<=max).map(n=>`<option>${n} ${n===1?'Person':'People'}</option>`).join('');
}
async function confirmBooking(){
  const name=document.getElementById('bName').value.trim(),phone=document.getElementById('bPhone').value.trim(),date=document.getElementById('bDate').value,time=document.getElementById('bTime').value;
  if(!name||!phone||!date||!time){showToast('⚠️ Please fill all fields');return;}
  if(!selected){showToast('⚠️ Please select a table');return;}
  const t=flat().find(x=>x.id===selected);
  const guests=parseInt(document.getElementById('bGuests').value);
  if(t&&guests>parseInt(t.seats)){showToast(`⚠️ This table has only ${t.seats} seats!`);return;}
  const bookingId = 'BK' + Date.now();
  const guestVal  = document.getElementById('bGuests').value;
  const bookingData = {
    id: bookingId,
    restaurant: 'Spice Garden',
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
function showToast(msg){const t=document.getElementById('toast');t.textContent=msg;t.style.display='block';setTimeout(()=>t.style.display='none',3500);}
render();
</script>
</body>
</html>
