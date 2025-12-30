<?php
$conn = new mysqli("localhost","root","","somanet_tech");
if($conn->connect_error) die("Database Error");

$products = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="icon" type="image/png" sizes="48x48" href="image/somanet_tech.png">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Somanet Technologies | Products</title>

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

/* ===== NAVIGATION ===== */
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

/* ===== PRODUCTS ===== */
.products-section{
  max-width:1300px;
  margin:auto;
  padding:50px 20px;
}

.products-title{
  text-align:center;
  margin-bottom:40px;
}
.products-title h2{
  font-size:30px;
  color:#0b5ed7;
}
.products-title p{
  color:#555;
  margin-top:8px;
}

.products-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));
  gap:25px;
}

.product-card{
  background:#fff;
  box-shadow:0 8px 22px rgba(0,0,0,.12);
  transition:.3s;
  overflow:hidden;
}
.product-card:hover{
  transform:translateY(-6px);
}

.product-card img{
  width:100%;
  height:180px;
  object-fit:cover;
}

.product-content{
  padding:18px;
}
.product-content h3{
  font-size:18px;
  color:#0b5ed7;
  margin-bottom:8px;
}
.product-content p{
  font-size:14px;
  line-height:1.6;
  color:#555;
}

.product-price{
  margin-top:10px;
  font-weight:bold;
  color:#0b5ed7;
}

.product-actions{
  margin-top:15px;
  display:flex;
  gap:10px;
}
.product-actions a{
  flex:1;
  text-align:center;
  padding:8px 10px;
  font-size:14px;
  text-decoration:none;
  border:1px solid #0b5ed7;
  color:#0b5ed7;
}
.product-actions a.buy{
  background:#0b5ed7;
  color:#fff;
}

/* ===== FOOTER ===== */
footer{
  background:#1e88e5;
  color:#fff;
  text-align:center;
  padding:25px;
  margin-top:50px;
}

/* ===== MOBILE ===== */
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
      <!-- <a href="service.php">Services</a> -->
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
  background:#ffff;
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
  color:#0b5ed7;

}
.logo img{height:38px;border-radius:6px}

.nav-links{
  display:flex;
  gap:25px;
  justify-content:center;
  flex:1;
}
.nav-links a{
  color:#0b5ed7;

  font-size:15px;
  transition:.3s;
}
.nav-links a:hover{color:#ffd54f}

.hamburger{
  display:none;
  font-size:26px;
  color:#0b5ed7;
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
 
    background:#fff;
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

<!-- PRODUCTS -->
<section class="products-section">

  <div class="products-title">
    <h2>Available Products</h2>
    <p>Browse all ICT products uploaded by Somanet Technologies Limited</p>
  </div>

  <div class="products-grid">
    <?php while($p = $products->fetch_assoc()): ?>
    <div class="product-card">

      <img src="uploads/<?= $p['image1'] ?: 'https://via.placeholder.com/400x250' ?>">

      <div class="product-content">
        <h3><?= htmlspecialchars($p['name']) ?></h3>

        <p><?= substr(strip_tags($p['description']),0,90) ?>...</p>

        <div class="product-price">
          TZS <?= number_format($p['current_price']) ?>
        </div>

        <div class="product-actions">
          <a href="product_details.php?id=<?= $p['id'] ?>">Details</a>
          <a class="buy"
             href="https://wa.me/255758345205?text=Hello%20I%20want%20<?= urlencode($p['name']) ?>"
             target="_blank">
            Order
          </a>
        </div>
      </div>

    </div>
    <?php endwhile; ?>
  </div>

</section>

<footer>
© <?= date("Y") ?> <b>Somanet Technologies Limited</b><br>
Dar es Salaam, Tanzania | info@somanettech.co.tz
</footer>

<script>
const hamburger = document.getElementById("hamburger");
const navLinks = document.getElementById("nav-links");
hamburger.onclick = () => navLinks.classList.toggle("active");
</script>

</body>
</html>
