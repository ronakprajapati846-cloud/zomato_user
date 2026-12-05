<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rooftop Paradise - Book a Table</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
body{background:#f8f8f8;}
nav{background:white;padding:14px 40px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 8px rgba(0,0,0,0.08);}
nav h1{font-size:26px;color:#e23744;margin:0;}nav a{color:#555;text-decoration:none;font-size:14px;}
.hero{background:linear-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.5)),url('https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?w=1200');background-size:cover;background-position:center;padding:55px 40px;color:white;text-align:center;}
.hero h2{font-size:36px;margin-bottom:8px;}.hero p{font-size:16px;opacity:0.9;}
.layout{display:flex;gap:30px;padding:35px 40px;max-width:1200px;margin:auto;flex-wrap:wrap;}
.seating-box{flex:1.4;min-width:320px;background:white;border-radius:16px;padding:28px;box-shadow:0 3px 15px rgba(0,0,0,0.08);}
.seating-box h3{font-size:18px;margin-bottom:6px;}.seating-box p{font-size:13px;color:#999;margin-bottom:20px;}
.legend{display:flex;gap:18px;margin-bottom:18px;flex-wrap:wrap;}
.legend-item{display:flex;align-items:center;gap:6px;font-size:13px;color:#555;}
.dot{width:14px;height:14px;border-radius:3px;}.dot.avail{background:#27ae60;}.dot.booked{background:#e23744;}.dot.selected{background:#3498db;}

/* Rooftop Paradise — open-air terrace with skyline view, lounge pods + edge tables */
.floor{background:linear-gradient(180deg,#1a1a2e 0%,#16213e 60%,#0f3460 100%);border-radius:12px;padding:20px;min-height:380px;position:relative;}
.skyline{text-align:center;font-size:11px;color:rgba(255,255,255,0.4);letter-spacing:2px;text-transform:uppercase;margin-bottom:16px;}
.stars{text-align:center;font-size:18px;margin-bottom:14px;letter-spacing:4px;}

/* Edge tables along railing */
.edge-label{font-size:11px;color:rgba(255,255,255,0.5);text-align:center;margin-bottom:8px;}
.edge-row{display:flex;gap:10px;justify-content:center;margin-bottom:16px;}
.table{border-radius:10px;padding:10px 8px;text-align:center;cursor:pointer;transition:0.2s;border:2px solid transparent;font-size:11px;font-weight:700;min-width:64px;}
.table.avail{background:rgba(39,174,96,0.25);color:#a8e6cf;border-color:rgba(39,174,96,0.5);}
.table.booked{background:rgba(226,55,68,0.25);color:#ffb3b3;border-color:rgba(226,55,68,0.4);cursor:not-allowed;opacity:0.6;}
.table.selected{background:rgba(52,152,219,0.35);color:#a8d8f0;border-color:#3498db;}
.table:hover:not(.booked){transform:scale(1.06);}
.table .seats{font-size:9px;opacity:0.8;margin-top:3px;}

/* Lounge pods — center */
.lounge-label{font-size:11px;color:rgba(255,255,255,0.5);text-align:center;margin-bottom:8px;}
.lounge-row{display:flex;gap:14px;justify-content:center;margin-bottom:16px;}
.pod{border-radius:50%;width:72px;height:72px;display:flex;flex-direction:column;align-items:center;justify-content:center;cursor:pointer;transition:0.2s;border:2px solid transparent;font-size:11px;font-weight:700;text-align:center;}
.pod.avail{background:rgba(243,156,18,0.25);color:#ffd89b;border-color:rgba(243,156,18,0.5);}
.pod.booked{background:rgba(226,55,68,0.25);color:#ffb3b3;border-color:rgba(226,55,68,0.4);cursor:not-allowed;opacity:0.6;}
.pod.selected{background:rgba(52,152,219,0.35);color:#a8d8f0;border-color:#3498db;}
.pod:hover:not(.booked){transform:scale(1.08);}
.pod .seats{font-size:9px;opacity:0.8;margin-top:2px;}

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
<div class="hero"><h2>Rooftop Paradise</h2><p>Lounge · Multi-Cuisine, Bar Food · ₹1,800 for two · ★ 4.4 · 🌆 Rooftop Seating</p></div>
<div class="layout">
  <div class="seating-box">
    <h3>🌆 Select Your Spot</h3>
    <p>Open-air rooftop — skyline edge tables + lounge pods</p>
    <div class="legend">
      <div class="legend-item"><div class="dot avail"></div> Available</div>
      <div class="legend-item"><div class="dot booked"></div> Booked</div>
      <div class="legend-item"><div class="dot selected"></div> Selected</div>
    </div>
    <div class="floor">
      <div class="stars">✨ 🌙 ✨ 🌟 ✨</div>
      <div class="skyline">🏙️ Skyline View — Railing Edge Tables</div>
      <div class="edge-row" id="edgeRow"></div>
      <div class="lounge-label">🛋️ Lounge Pods — Center</div>
      <div class="lounge-row" id="loungeRow"></div>
      <div class="edge-label" style="margin-top:8px;">🚪 Entrance Side Tables</div>
      <div class="edge-row" id="entranceRow"></div>
    </div>
  </div>
  <div class="form-box">
    <h3>📋 Booking Details</h3>
    <label>Your Name</label><input type="text" id="bName" placeholder="Full Name">
    <label>Phone Number</label><input type="tel" id="bPhone" placeholder="+91 XXXXX XXXXX">
    <label>Date</label><input type="date" id="bDate">
    <label>Time Slot</label>
    <select id="bTime"><option value="">Select time</option><option>6:00 PM</option><option>7:00 PM</option><option>8:00 PM</option><option>9:00 PM</option><option>10:00 PM</option></select>
    <label>Guests</label>
    <select id="bGuests"><option>2 People</option><option>4 People</option><option>6 People</option><option>8+ People</option></select>
    <div class="selected-info" id="selectedInfo">No spot selected yet. Click a table above.</div>
    <button class="btn-confirm" onclick="confirmBooking()">Confirm Booking</button>
  </div>
</div>
<div class="toast" id="toast"></div>
<script>
const edge=[{id:'E1',seats:'2',status:'avail'},{id:'E2',seats:'2',status:'booked'},{id:'E3',seats:'4',status:'avail'},{id:'E4',seats:'2',status:'avail'},{id:'E5',seats:'4',status:'booked'}];
const lounge=[{id:'LP1',seats:'4',status:'avail'},{id:'LP2',seats:'6',status:'booked'},{id:'LP3',seats:'4',status:'avail'},{id:'LP4',seats:'6',status:'avail'}];
const entrance=[{id:'EN1',seats:'2',status:'avail'},{id:'EN2',seats:'2',status:'avail'},{id:'EN3',seats:'4',status:'booked'},{id:'EN4',seats:'2',status:'avail'}];
let selected=null;
function flat(){return [...edge,...lounge,...entrance];}
function tHTML(t,cls){return `<div class="${cls} ${t.status}" id="${t.id}" onclick="selectTable('${t.id}')">${t.id}<div class="seats">${t.seats}p</div></div>`;}
function render(){
  document.getElementById('edgeRow').innerHTML=edge.map(t=>tHTML(t,'table')).join('');
  document.getElementById('loungeRow').innerHTML=lounge.map(t=>tHTML(t,'pod')).join('');
  document.getElementById('entranceRow').innerHTML=entrance.map(t=>tHTML(t,'table')).join('');
}
function selectTable(id){
  const all=flat();const t=all.find(x=>x.id===id);if(t.status==='booked')return;
  if(selected){const o=all.find(x=>x.id===selected);const el=document.getElementById(selected);if(el){const cls=o.id.startsWith('LP')?'pod':'table';el.className=cls+' '+o.status;}}
  selected=id;
  const cls=id.startsWith('LP')?'pod':'table';
  document.getElementById(id).className=cls+' selected';
  const zone=id.startsWith('E')&&!id.startsWith('EN')?'Skyline Edge':id.startsWith('LP')?'Lounge Pod':'Entrance Side';
  document.getElementById('selectedInfo').innerHTML=`✅ <strong>${zone} ${id}</strong> — ${t.seats} persons`;
}
async function confirmBooking(){
  const name=document.getElementById('bName').value.trim(),phone=document.getElementById('bPhone').value.trim(),date=document.getElementById('bDate').value,time=document.getElementById('bTime').value;
  if(!name||!phone||!date||!time){showToast('⚠️ Please fill all fields');return;}
  if(!selected){showToast('⚠️ Please select a spot');return;}
  const t=flat().find(x=>x.id===selected);
  const bookingId = 'BK' + Date.now();
  const guestVal  = document.getElementById('bGuests').value;
  const bookingData = {
    id: bookingId,
    restaurant: 'Rooftop Paradise',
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
