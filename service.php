<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Somanet Technologies | Our Services</title>

<style>
*{
  box-sizing:border-box;
  margin:0;
  padding:0;
  font-family:'Segoe UI', sans-serif;
}
body{
  background:#f4f6f9;
  color:#333;
}

/* HEADER */
.top-nav{
  background:#fff;
  border-bottom:1px solid #e5e7eb;
  position:sticky;
  top:0;
  z-index:1000;
}
.nav-container{
  max-width:1300px;
  margin:auto;
  padding:12px 20px;
  display:flex;
  align-items:center;
  justify-content:space-between;
}
.logo{
  display:flex;
  align-items:center;
  gap:10px;
  font-weight:700;
  font-size:18px;
}
.logo img{ height:36px; }

.nav-links{
  display:flex;
  gap:28px;
}
.nav-links a{
  text-decoration:none;
  color:#111;
  font-size:15px;
}
.nav-links a:hover{ color:#0b5ed7; }

.hamburger{
  display:none;
  font-size:26px;
  cursor:pointer;
}

/* HERO */
.hero{
  background:linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6)),
  url("image/1.png");
  background-size:cover;
  background-position:center;
  color:#fff;
  text-align:center;
  padding:100px 20px;
}
.hero h1{
  font-size:42px;
  margin-bottom:15px;
}
.hero p{
  font-size:18px;
  max-width:800px;
  margin:auto;
  line-height:1.6;
}

/* SERVICES */
.services-section{
  max-width:1300px;
  margin:auto;
  padding:60px 20px;
}
.services-title{
  text-align:center;
  margin-bottom:50px;
}
.services-title h2{
  font-size:32px;
  color:#0b5ed7;
}
.services-title p{
  font-size:16px;
  margin-top:10px;
  color:#555;
}

.services-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));
  gap:25px;
}

.service-card{
  background:#fff;
  box-shadow:0 8px 22px rgba(0,0,0,.12);
  transition:.3s;
  overflow:hidden;
}
.service-card:hover{
  transform:translateY(-6px);
}

.service-card img{
  width:100%;
  height:160px;
  object-fit:cover;
}

.service-content{
  padding:20px;
}
.service-content h3{
  font-size:20px;
  color:#a20000;
  margin-bottom:10px;
}
.service-content p{
  font-size:14px;
  line-height:1.6;
  color:#555;
}
.service-content a{
  display:inline-block;
  margin-top:12px;
  font-size:14px;
  text-decoration:none;
  color:#0b5ed7;
  font-weight:600;
}

/* CTA */
.cta-section{
  background:#0b5ed7;
  color:#fff;
  text-align:center;
  padding:60px 20px;
}
.cta-section h2{
  font-size:30px;
  margin-bottom:15px;
}
.cta-section a{
  display:inline-block;
  margin-top:20px;
  padding:14px 28px;
  background:#ffc107;
  color:#000;
  font-weight:bold;
  text-decoration:none;
}

/* FOOTER */
footer{
  background:#1e88e5;
  color:#fff;
  text-align:center;
  padding:25px;
  margin-top:50px;
}

/* MOBILE */
@media(max-width:800px){
  .nav-links{
    display:none;
    position:absolute;
    top:60px;
    left:0;
    width:100%;
    background:#fff;
    flex-direction:column;
    padding:20px;
  }
  .nav-links.active{ display:flex; }
  .hamburger{ display:block; }
}
</style>
</head>
<body>

<header class="top-nav">
  <div class="nav-container">
    <div class="logo">
      <img src="image/somanet_tech.png" alt="Somanet Tech">
      <span>Somanet Tech</span>
    </div>

    <nav class="nav-links" id="nav-links">
      <a href="index.php">Home</a>
      <a href="corse.php">Courses</a>
      <a href="display_pro.php">Products</a>
      <a href="service.php">Services</a>
      <a href="about_us.php">About</a>
      <a href="contact_us.php">Contact</a>
      <a href="login.php"><b>Login</b></a>
    </nav>

    <div class="hamburger" id="hamburger">&#9776;</div>
  </div>
</header>

<style>
*{box-sizing:border-box}
body{margin:0;font-family:'Segoe UI',sans-serif;background:#f5f5f7;color:#333}
a{text-decoration:none;color:inherit}

/* ===== NAVBAR ===== */
.top-nav{
  background:#a20000;
  position:sticky;
  top:0;
  z-index:1000;
}
.nav-container{
  max-width:1300px;
  margin:auto;
  padding:12px 20px;
  display:flex;
  align-items:center;
  justify-content:space-between;
}
.logo{
  display:flex;
  align-items:center;
  gap:10px;
  font-size:18px;
  font-weight:700;
  color:#fff;
}
.logo img{height:38px;border-radius:6px}

.nav-links{
  display:flex;
  gap:25px;
  justify-content:center;
  flex:1;
}
.nav-links a{
  color:#fff;
  font-size:15px;
  transition:.3s;
}
.nav-links a:hover{color:#ffd54f}

.hamburger{
  display:none;
  font-size:26px;
  color:#fff;
  cursor:pointer;
}

/* ===== MOBILE ===== */
@media(max-width:768px){
  .nav-links{
    display:none;
    position:absolute;
    top:60px;
    left:0;
    width:100%;
    flex-direction:column;
    background:#a20000;
    padding:15px 0;
  }
  .nav-links.active{
    display:flex;
  }
  .nav-links a{
    margin:10px 0;
    text-align:center;
  }
  .hamburger{
    display:block;
  }
}
</style>

<script>
const hamburger = document.getElementById("hamburger");
const navLinks = document.getElementById("nav-links");

hamburger.addEventListener('click', () => {
  navLinks.classList.toggle('active');
});
</script>


<!-- HERO
<section class="hero">
  <h1>Our Professional ICT Services</h1>
  <p>
    Somanet Technologies Limited provides reliable, modern and affordable ICT solutions
    designed to support businesses, institutions and individuals.
  </p>
</section> -->

<!-- SERVICES -->
<section class="services-section">
  <div class="services-title">
    <h2>What We Offer</h2>
    <p>Comprehensive ICT services tailored to your needs</p>
  </div>

  <div class="services-grid">

    <div class="service-card">
      <img src="image/service1.jpg">
      <div class="service-content">
        <h3>ICT Infrastructure</h3>
        <p>
          Design, installation and maintenance of computer networks,
          servers, cabling systems and enterprise ICT infrastructure.
        </p>
        <a href="contact_us.php">Request Service →</a>
      </div>
    </div>

    <div class="service-card">
      <img src="image/service2.jpg">
      <div class="service-content">
        <h3>Internet & Hotspot Solutions</h3>
        <p>
          Installation and management of hotspot systems, routers,
          bandwidth control and secure internet access solutions.
        </p>
        <a href="contact_us.php">Request Service →</a>
      </div>
    </div>

    <div class="service-card">
      <img src="image/service3.jpg">
      <div class="service-content">
        <h3>Technical Support</h3>
        <p>
          Professional computer repair, troubleshooting, system upgrades,
          software installation and ICT support services.
        </p>
        <a href="contact_us.php">Request Service →</a>
      </div>
    </div>

    <div class="service-card">
      <img src="image/service4.jpg">
      <div class="service-content">
        <h3>ICT Training</h3>
        <p>
          Practical ICT training including programming, networking,
          system administration and digital skills development.
        </p>
        <a href="corse.php">View Courses →</a>
      </div>
    </div>

  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <h2>Ready to Work With Us?</h2>
  <p>Contact Somanet Technologies Limited today for professional ICT solutions.</p>
  <a href="contact_us.php">Contact Us</a>
</section>

<!-- FOOTER -->
<footer>
© 2025 <b>Somanet Technologies Limited</b><br>
Makumbusho, Dar es Salaam, Tanzania | info@somanettech.co.tz
</footer>

<script>
const hamburger = document.getElementById("hamburger");
const navLinks = document.getElementById("nav-links");
hamburger.onclick = () => navLinks.classList.toggle("active");
</script>

</body>
</html>
