<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tandoor Tales - Book a Table</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
body{background:#f8f8f8;}
nav{background:white;padding:14px 40px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 8px rgba(0,0,0,0.08);}
nav h1{font-size:26px;color:#e23744;margin:0;}nav a{color:#555;text-decoration:none;font-size:14px;}
.hero{background:linear-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.5)),url('https://images.unsplash.com/photo-1550966871-3ed3cdb5ed0c?w=1200');background-size:cover;background-position:center;padding:55px 40px;color:white;text-align:center;}
.hero h2{font-size:36px;margin-bottom:8px;}.hero p{font-size:16px;opacity:0.9;}
.layout{display:flex;gap:30px;padding:35px 40px;max-width:1200px;margin:auto;flex-wrap:wrap;}
.seating-box{flex:1.4;min-width:320px;background:white;border-radius:16px;padding:28px;box-shadow:0 3px 15px rgba(0,0,0,0.08);}
.seating-box h3{font-size:18px;margin-bottom:6px;}.seating-box p{font-size:13px;color:#999;margin-bottom:20px;}
.legend{display:flex;gap:18px;margin-bottom:18px;flex-wrap:wrap;}
.legend-item{display:flex;align-items:center;gap:6px;font-size:13px;color:#555;}
.dot{width:14px;height:14px;border-radius:3px;}.dot.avail{background:#27ae60;}.dot.booked{background:#e23744;}.dot.selected{background:#3498db;}

/* Tandoor Tales — Traditional dhaba-style with charpai seating + family booths */
.floor{background:#fdf3e3;border-radius:12px;padding:20px;min-height:380px;}
.tandoor-center{background:linear-gradient(135deg,#e74c3c,#c0392b);border-radius:50%;width:80px;height:80px;display:flex;flex-direction:column;align-items:center;justify-content:center;color:white;font-size:11px;font-weight:700;margin:0 auto 16px;box-shadow:0 0 20px rgba(231,76,60,0.4);}
.zone-label{font-size:11px;font-weight:700;color:#8B4513;text-transform:uppercase;letter-spacing:1px;margin-bottom:10px;text-align:center;}

/* Charpai / low seating around tandoor */
.ring-row{display:flex;gap:10px;justify-content:center;margin-bottom:14px;}
.charpai{border-radius:6px;padding:10px 10px;text-align:center;cursor:pointer;transition:0.2s;border:2px solid transparent;font-size:11px;font-weight:700;min-width:68px;}
.charpai.avail{background:#fde8c8;color:#8B4513;border-color:#f0c080;}
.charpai.booked{background:#f8d7da;color:#721c24;border-color:#f5c6cb;cursor:not-allowed;opacity:0.7;}
.charpai.selected{background:#d0e8ff;color:#0c5460;border-color:#3498db;}
.charpai:hover:not(.booked){transform:scale(1.05);}
.charpai .seats{font-size:9px;opacity:0.8;margin-top:3px;}

/* Family booths */
.booths-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-top:14px;}
.booth{border-radius:10px;padding:12px 8px;text-align:center;cursor:pointer;transition:0.2s;border:2px solid transparent;font-size:12px;font-weight:700;}
.booth.avail{background:#d4edda;color:#155724;border-color:#b2dfdb;}
.booth.booked{background:#f8d7da;color:#721c24;border-color:#f5c6cb;cursor:not-allowed;opacity:0.7;}
.booth.selected{background:#d0e8ff;color:#0c5460;border-color:#3498db;}
.booth:hover:not(.booked){transform:scale(1.04);}
.booth .seats{font-size:10px;opacity:0.8;margin-top:3px;}

.form-box{flex:1;min-width:280px;background:white;border-radius:16px;padding:28px;box-shadow:0 3px 15px rgba(0,0,0,0.08);}
.form-box h3{font-size:18px;margin-bottom:20px;}
label{font-size:13px;font-weight:600;color:#444;display:block;margin-bottom:5px;}
input,select{width:100%;padding:11px 14px;border:1.5px solid #ddd;border-radius:9px;font-size:14px;outline:none;margin-bottom:16px;box-sizing:border-box;}
input:focus,select:focus{border-color:#e23744;}
.selected-info{background:#fff8f0;border-radius:10px;padding:14px;margin-bottom:16px;font-size:14px;color:#555;min-height:48px;}
.btn-confirm{width:100%;padding:14px;background:#e23744;color:white;border:none;border-radius:10px;font-size:16px;font-weight:700;cursor:pointer;}
.toast{position:fixed;bottom:28px;left:50%;transform:translateX(-50%);background:#1c1c1c;color:white;padding:13px 28px;border-radius:30px;font-size:14px;z-index:9999;display:none;}
</style>
</head>
<body>
<nav><a href="../cravingo-index.php"><h1>Cravingo Bite Rush</h1></a><a href="index.php">← All Restaurants</a></nav>
<div class="hero"><h2>Tandoor Tales</h2><p>Fine Dining · North Indian, Punjabi, Tandoor · ₹1,500 for two · ★ 4.7 · 🔥 Authentic Tandoor</p></div>
<div class="layout">
  <div class="seating-box">
    <h3>🔥 Select Your Table</h3>
    <p>Traditional dhaba-style — charpai seating around live tandoor + family booths</p>
    <div class="legend">
      <div class="legend-item"><div class="dot avail"></div> Available</div>
      <div class="legend-item"><div class="dot booked"></div> Booked</div>
      <div class="legend-item"><div class="dot selected"></div> Selected</div>
    </div>
    <div class="floor">
      <div class="tandoor-center">🔥<br>Live<br>Tandoor</div>
      <div class="zone-label">🪵 Charpai Seating — Around Tandoor</div>
      <div class="ring-row" id="ringRow1"></div>
      <div class="ring-row" id="ringRow2"></div>
      <div style="border-top:2px dashed #f0c080;margin:12px 0;"></div>
      <div class="zone-label">🏠 Family Booths</div>
      <div class="booths-grid" id="boothsGrid"></div>
    </div>
  </div>
  <div class="form-box">
    <h3>📋 Booking Details</h3>
    <label>Your Name</label><input type="text" id="bName" placeholder="Full Name">
    <label>Phone Number</label><input type="tel" id="bPhone" placeholder="+91 XXXXX XXXXX">
    <label>Date</label><input type="date" id="bDate">
    <label>Time Slot</label>
    <select id="bTime"><option value="">Select time</option><option>12:00 PM</option><option>1:00 PM</option><option>2:00 PM</option><option>7:00 PM</option><option>8:00 PM</option><option>9:00 PM</option></select>
    <label>Guests</label>
    <select id="bGuests"><option>2 People</option><option>4 People</option><option>6 People</option><option>8 People</option><option>10+ People</option></select>
    <div class="selected-info" id="selectedInfo">No table selected yet. Click a table above.</div>
    <button class="btn-confirm" onclick="confirmBooking()">Confirm Booking</button>
  </div>
</div>
<div class="toast" id="toast"></div>
<script>
const ring1=[{id:'C1',seats:'2',status:'avail'},{id:'C2',seats:'4',status:'booked'},{id:'C3',seats:'2',status:'avail'},{id:'C4',seats:'4',status:'avail'}];
const ring2=[{id:'C5',seats:'2',status:'booked'},{id:'C6',seats:'4',status:'avail'},{id:'C7',seats:'2',status:'avail'},{id:'C8',seats:'4',status:'avail'}];
const booths=[{id:'B1',label:'Booth 1',seats:'6',status:'avail'},{id:'B2',label:'Booth 2',seats:'8',status:'booked'},{id:'B3',label:'Booth 3',seats:'6',status:'avail'},{id:'B4',label:'Booth 4',seats:'10',status:'avail'},{id:'B5',label:'Booth 5',seats:'8',status:'avail'},{id:'B6',label:'Booth 6',seats:'6',status:'booked'}];
let selected=null;
function flat(){return [...ring1,...ring2,...booths];}
function cHTML(t){return `<div class="charpai ${t.status}" id="${t.id}" onclick="selectTable('${t.id}')">Charpai ${t.id}<div class="seats">${t.seats}p</div></div>`;}
function bHTML(t){return `<div class="booth ${t.status}" id="${t.id}" onclick="selectTable('${t.id}')">${t.label}<div class="seats">${t.seats}p</div></div>`;}
function render(){
  document.getElementById('ringRow1').innerHTML=ring1.map(cHTML).join('');
  document.getElementById('ringRow2').innerHTML=ring2.map(cHTML).join('');
  document.getElementById('boothsGrid').innerHTML=booths.map(bHTML).join('');
}
function selectTable(id){
  const all=flat();const t=all.find(x=>x.id===id);if(t.status==='booked')return;
  if(selected){const o=all.find(x=>x.id===selected);const el=document.getElementById(selected);if(el){const cls=o.id.startsWith('B')?'booth':'charpai';el.className=cls+' '+o.status;}}
  selected=id;
  const cls=id.startsWith('B')?'booth':'charpai';
  document.getElementById(id).className=cls+' selected';
  const zone=id.startsWith('B')?'Family Booth':'Charpai';
  document.getElementById('selectedInfo').innerHTML=`✅ <strong>${zone} ${id}</strong> — ${t.seats} persons`;
}
async function confirmBooking(){
  const name=document.getElementById('bName').value.trim(),phone=document.getElementById('bPhone').value.trim(),date=document.getElementById('bDate').value,time=document.getElementById('bTime').value;
  if(!name||!phone||!date||!time){showToast('⚠️ Please fill all fields');return;}
  if(!selected){showToast('⚠️ Please select a table');return;}
  const t=flat().find(x=>x.id===selected);
  const bookingId = 'BK' + Date.now();
  const guestVal  = document.getElementById('bGuests').value;
  const bookingData = {
    id: bookingId,
    restaurant: 'Tandoor Tales',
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
