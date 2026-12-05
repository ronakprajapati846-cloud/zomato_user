<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - Fashion Hub</title>
<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#f4f6fb;
    color:#333;
}

nav{
    position:sticky;
    top:0;
    z-index:1000;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 50px;
    background:linear-gradient(90deg,#667eea,#764ba2);
    box-shadow:0 4px 10px rgba(0,0,0,0.2);
}

nav h1{
    color:#fff;
    font-size:22px;
}

nav a{
    color:white;
    text-decoration:none;
    margin-left:25px;
    transition:0.3s;
}

nav a:hover{
    opacity:0.8;
}

.hero{
    background:linear-gradient(120deg,#667eea,#764ba2);
    color:white;
    text-align:center;
    padding:80px 20px;
}

.hero h2{
    font-size:40px;
    margin-bottom:15px;
}

.hero p{
    font-size:18px;
    max-width:600px;
    margin:auto;
}

.contact-container{
    display:flex;
    gap:40px;
    padding:70px 50px;
    max-width:1200px;
    margin:auto;
    flex-wrap:wrap;
}

.contact-info{
    flex:1;
    min-width:300px;
}

.info-card{
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    margin-bottom:30px;
}

.info-card h3{
    margin-bottom:20px;
    color:#667eea;
}

.info-item{
    display:flex;
    align-items:center;
    margin:15px 0;
    font-size:16px;
}

.info-item span{
    font-size:24px;
    margin-right:15px;
}

.contact-form{
    flex:1;
    min-width:300px;
}

.form-card{
    background:white;
    padding:40px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

.form-card h3{
    margin-bottom:25px;
    color:#111;
    font-size:28px;
}

.form-group{
    margin-bottom:20px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    color:#555;
    font-weight:500;
}

.form-group input,
.form-group textarea{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:8px;
    font-size:16px;
    transition:0.3s;
}

.form-group input:focus,
.form-group textarea:focus{
    outline:none;
    border-color:#667eea;
}

.form-group textarea{
    resize:vertical;
    min-height:120px;
}

.submit-btn{
    width:100%;
    padding:15px;
    background:linear-gradient(90deg,#667eea,#764ba2);
    color:white;
    border:none;
    border-radius:8px;
    font-size:18px;
    cursor:pointer;
    transition:0.3s;
}

.submit-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(102,126,234,0.4);
}

.map-section{
    padding:50px;
    text-align:center;
}

.map-section h3{
    font-size:32px;
    margin-bottom:30px;
}

.map-placeholder{
    background:#ddd;
    height:400px;
    border-radius:15px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:24px;
    color:#999;
}

footer{
    background:#111;
    color:white;
    text-align:center;
    padding:25px;
}

@media(max-width:768px){
    nav{
        flex-direction:column;
        gap:10px;
    }
    
    .contact-container{
        flex-direction:column;
    }
}
</style>
</head>
<body>

<nav>
    <h1>Fashion Hub</h1>
    <div>
        <a href="cravingo-index.php">Home</a>
        <a href="#contact">Contact</a>
    </div>
</nav>

<section class="hero">
    <h2>Contact Us</h2>
    <p>We'd love to hear from you! Get in touch with our team for any questions or support.</p>
</section>

<div class="contact-container" id="contact">
    
    <div class="contact-info">
        <div class="info-card">
            <h3>Contact Information</h3>
            
            <div class="info-item">
                <span>📍</span>
                <div>
                    <strong>Address:</strong><br>
                    123 Fashion Street, Style Plaza<br>
                    Mumbai, Maharashtra 400001
                </div>
            </div>
            
            <div class="info-item">
                <span>📞</span>
                <div>
                    <strong>Phone:</strong><br>
                    +91 9876543210
                </div>
            </div>
            
            <div class="info-item">
                <span>✉️</span>
                <div>
                    <strong>Email:</strong><br>
                    support@fashionhub.com
                </div>
            </div>
            
            <div class="info-item">
                <span>🕒</span>
                <div>
                    <strong>Business Hours:</strong><br>
                    Mon - Sat: 10:00 AM - 8:00 PM<br>
                    Sunday: Closed
                </div>
            </div>
        </div>
        
        <div class="info-card">
            <h3>Follow Us</h3>
            <div style="display:flex; gap:15px; font-size:30px; margin-top:20px;">
                <a href="#" style="text-decoration:none;">📘</a>
                <a href="#" style="text-decoration:none;">📸</a>
                <a href="#" style="text-decoration:none;">🐦</a>
                <a href="#" style="text-decoration:none;">▶️</a>
            </div>
        </div>
    </div>
    
    <div class="contact-form">
        <div class="form-card">
            <h3>Send Us a Message</h3>
            
            <form id="contactForm">
                <div class="form-group">
                    <label>Your Name</label>
                    <input type="text" id="cName" placeholder="Enter your name" required>
                </div>
                
                <div class="form-group">
                    <label>Your Email</label>
                    <input type="email" id="cEmail" placeholder="Enter your email" required>
                </div>
                
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" id="cPhone" placeholder="Enter your phone number">
                </div>
                
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" id="cSubject" placeholder="What is this about?">
                </div>
                
                <div class="form-group">
                    <label>Message</label>
                    <textarea id="cMessage" placeholder="Write your message here..." required></textarea>
                </div>
                
                <button type="submit" id="cSubmitBtn" class="submit-btn">Send Message</button>
                
                <p id="cStatusMsg" style="margin-top:15px; text-align:center; color:#999; font-size:14px;">
                    We'll respond within 24 hours
                </p>
            </form>
        </div>
    </div>
    
</div>

<script>
document.getElementById('contactForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = document.getElementById('cSubmitBtn');
    const msg = document.getElementById('cStatusMsg');
    btn.disabled = true;
    btn.textContent = 'Sending...';

    const payload = {
        name: document.getElementById('cName').value.trim(),
        email: document.getElementById('cEmail').value.trim(),
        phone: document.getElementById('cPhone').value.trim(),
        subject: document.getElementById('cSubject').value.trim(),
        message: document.getElementById('cMessage').value.trim()
    };

    try {
        const res = await fetch('save_contact.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.success) {
            msg.innerHTML = '<span style="color:#10b981;font-weight:700;">✅ Message sent & saved in Cloud Firestore!</span>';
            document.getElementById('contactForm').reset();
        } else {
            msg.innerHTML = '<span style="color:#ef4444;">❌ ' + (data.message || 'Failed to send') + '</span>';
        }
    } catch (err) {
        msg.innerHTML = '<span style="color:#ef4444;">❌ Network error. Please try again.</span>';
    } finally {
        btn.disabled = false;
        btn.textContent = 'Send Message';
    }
});
</script>

<div class="map-section">
    <h3>Find Us Here</h3>
    <div class="map-placeholder">
        🗺️ Map Location
    </div>
</div>

<footer>
    <h3>Fashion Hub</h3>
    <p>© 2026 Fashion Hub | All Rights Reserved</p>
</footer>

</body>
</html>
