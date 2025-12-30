<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="icon" type="image/png" sizes="48x48" href="image/somanet_tech.png">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Somanet Technologies Limited | About Us</title>
<link rel="icon" type="image/png" sizes="48x48" href="image/somanet_tech.png">
<style>
body{
    margin:0;
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background:#f8f9fa;
    color:#333;
}
a{text-decoration:none;color:#0b5ed7;}
a:hover{text-decoration:underline;}

* ===== NAVBAR ===== */
.top-nav{
  background:#0b5ed7;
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
}
.nav-links a{
  color:#0b5ed7;
  font-size:15px;
}
.nav-links a:hover{color:#ffd54f}

.search-box{
  display:flex;
  align-items:center;
  border:1px solid #ddd;
  border-radius:20px;
  padding:4px 10px;
  background:#fff;
}
.search-box input{
  border:none;
  outline:none;
  width:130px;
}
.search-box button{
  background:none;
  border:none;
  cursor:pointer;
}

.hamburger{
  display:none;
  font-size:26px;
  color:#fff;
  cursor:pointer;
}

/* Hero */
.hero {
    width:100%;
    height:400px;
    background:url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f') center/cover no-repeat;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
    text-shadow:0 2px 6px rgba(0,0,0,0.6);
    font-size:36px;
    font-weight:700;
}

/* Container */
.container {
    max-width:1200px;
    margin:auto;
    padding:50px 20px;
    display:flex;
    flex-direction:column;
    gap:60px;
}

/* Section */
.section {
    display:flex;
    flex-wrap:wrap;
    gap:40px;
    align-items:center;
    border:2px solid #0b5ed7;
    border-radius:20px;
    padding:30px;
    background:#fff;
}
.section img {
    flex:1 1 45%;
    max-width:45%;
    height:auto;
    border-radius:20px;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
    transition:0.3s;
}
.section img:hover {transform:scale(1.05);}
.section .content {
    flex:1 1 50%;
    display:flex;
    flex-direction:column;
    justify-content:center;
    gap:15px;
}
.section h2 {color:#0b5ed7;font-size:28px;margin-bottom:10px;}
.section p {font-size:16px;line-height:1.8;color:#555;}
.section ul {padding-left:20px;}

/* Cards for team */
.cards {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}
.card {
    background:#fff;
    padding:20px;
    border-radius:15px;
    box-shadow:0 6px 18px rgba(0,0,0,0.1);
    text-align:center;
    transition:0.3s;
    display:flex;
    flex-direction:column;
    align-items:center;
    gap:10px;
}
.card:hover {transform:translateY(-5px);box-shadow:0 12px 25px rgba(0,0,0,0.12);}
.card img {width:100%;border-radius:12px;max-width:150px;}
.card h4 {color:#0b5ed7;margin-bottom:5px;}
.card p {font-size:14px;line-height:1.5;text-align:center;}

/* Footer */
footer {
    background:#222;
    color:#fff;
    text-align:center;
    padding:40px;
    font-size:15px;
    letter-spacing:0.5px;
}

@media(max-width:900px){
    .section {flex-direction:column;}
    .section img, .section .content {flex:1 1 100%; max-width:100%;}
    .hero {font-size:28px;}
}
/* ===== LOGO STYLE ===== */
.logo{
  display:flex;
  align-items:center;
  gap:10px;
  font-size:20px;
  font-weight:700;
  color:#0b5ed7;
  cursor:pointer;
}

.logo img{
  height:42px;
  width:auto;
  border-radius:8px;
  transition:0.3s ease;
}

.logo span{
  font-size:20px;
  font-weight:700;
  letter-spacing:0.5px;
}

/* Hover effect */
.logo:hover img{
  transform:scale(1.08);
}

/* ===== MOBILE ===== */
@media(max-width:768px){
  .logo img{
    height:36px;
  }
  .logo span{
    font-size:18px;
  }
}
</style>
</head>
<body>

<header class="top-nav">
  <div class="nav-container">
    <div class="logo">
      <img src="image/somanet_tech.png">
      <span>Somanet Tech</span>
    </div>

    <nav class="nav-links" id="nav-links">
      <a href="index.php">Home</a>
      <a href="corse.php">Courses</a>
      <a href="display_pro.php">Products</a>
      <!-- <a href="service.php">services</a> -->
      <a href="about_us.php">About</a>
      <a href="contact_us.php">Contact</a>
      <a href="login.php"><b>Login</b></a>
    </nav>

    <div class="search-box">
      <input type="text" placeholder="Search">
      <button>🔍</button>
    </div>

    <div class="hamburger" id="hamburger">&#9776;</div>
  </div>
</header>

<div class="hero">About Somanet Technologies LTD</div>

<div class="container">

  <!-- About the Company -->
  <div class="section">
    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f" alt="Somanet Team">
    <div class="content">
      <h2>About the Company</h2>
      <p>SOMANET TECHNOLOGIES LIMITED, established in 2025 and headquartered in Dar es Salaam,  
        Tanzania, is a dynamic ICT solutions provider committed to unlocking the power of networks
         and digital transformation. We specialize in IT infrastructure,
          internet and Hotspot services, technical support, and ICT training.
           Our team is dedicated to empowering individuals and businesses through innovative, 
           reliable, and accessible technology solutions.</p>
    </div>
  </div>

  <!-- Vision & Mission -->
  <div class="section">
    <img src="https://images.unsplash.com/photo-1532614338840-0e7e99e05c4a" alt="Vision">
    <div class="content">
      <h2>Vision</h2>
      <p>To be a leading force in unlocking digital potential by delivering innovative ICT solutions and inspiring digital mastery.</p>
      <h2>Mission</h2>
      <p>To provide high-quality, affordable ICT services and training that connect communities, build capacity, and enable growth through technology.</p>
      <h2>Core Values</h2>
      <p>Unlock Networks and Inspiring Mastery</p>
    </div>
  </div>

  <!-- Products & Services -->
  <div class="section">
    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f" alt="Somanet Team">  
    <div class="content">
      <h2>Products & Services</h2>
      <ol>
        <li>IT and Networking Solutions</li>
        <li>Provision of Internet and Wi-Fi Services</li>
        <li>Technical Support and Maintenance</li>
        <li>ICT and Digital Skills Training</li>
        <li>ICT Consultancy and Solutions</li>
        <li>ICT Equipment Supply and Installation</li>
        <li>Software Development and Integration</li>
      </ol>
    </div>
  </div>

  <!-- Contact Information -->
  <div class="section">
    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f" alt="Somanet Team">
    <div class="content">
      <h2>Contact Us</h2>
      <ol>
        <li><b>Email:</b> info@somanettech.co.tz</li>
        <li><b>Phone:</b> +255758345205</li>
        <li><b>Office Address:</b> Makumbusho, Dar es Salaam, Tanzania</li>
        <li><b>Website:</b> <a href="https://somanettech.co.tz" target="_blank">https://somanettech.co.tz</a></li>
      </ol>
    </div>
  </div>

  <!-- Leadership Team -->
  <div class="section">
    <div class="content" style="width:100%;">
      <h2>Our Leadership Team</h2>
      <div class="cards">
        <div class="card">
          <img src="image/john.jpg" alt="CEO">
          <h4>John Thadeo lazaro</h4>
          <p>Chief Executive Officer somanet_tech</p>
        </div>
        
       <div class="card">
          <img src="image/john.jpg" alt="CEO">
          <h4>John Thadeo lazaro</h4>
          <p>Chief Executive Officer somanet_tech</p>
        </div>
        <div class="card">
          <img src="image/john.jpg" alt="CEO">
          <h4>John Thadeo lazaro</h4>
          <p>Chief Executive Officer somanet_tech</p>
        </div>
        
      </div>
    </div>
  </div>

</div>

<footer>
  <p>&copy; 2025 Somanet Technologies Limited</p>
  <p>Elimu na Biashara kwa Maendeleo</p>
</footer>

</body>
</html>
