<?php
session_start();
$conn = new mysqli("localhost","root","","somanet_tech");
if($conn->connect_error) die("Database connection failed: ".$conn->connect_error);

$courses  = $conn->query("SELECT * FROM courses ORDER BY created_at DESC");
$products = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  
<link rel="icon" type="image/png" sizes="48x48" href="image/somanet_tech.png">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description"
    content="Somanet Technologies Limited – Online learning platform and digital products in Tanzania">
  <meta name="keywords" content="Somanet Tech, Online Courses Tanzania, ICT Training, Technology">
  <meta name="author" content="Somanet Technologies Limited">
  <title>Somanet L.T.D | Online Learning & Business</title>
  <style>
    * {
      box-sizing: border-box
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: #f5f5f7;
      color: #333
    }

    a {
      text-decoration: none;
      color: inherit
    }

    /* NAVBAR */
    .top-nav {
      background: #f5f5f7;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .nav-container {
      max-width: 1300px;
      margin: auto;
      padding: 12px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 18px;
      font-weight: 700;
      color: #0b5ed7;
    }

    .logo img {
      height: 38px;
      border-radius: 6px
    }

    .nav-links {
      display: flex;
      gap: 25px
    }

    .nav-links a {
      color: #0b5ed7;
      font-size: 15px
    }

    .nav-links a:hover {
      color: #ffd54f
    }

    .search-box {
      display: flex;
      align-items: center;
      border: 1px solid #ddd;
      border-radius: 20px;
      padding: 4px 10px;
      background: #fff
    }

    .search-box input {
      border: none;
      outline: none;
      width: 130px
    }

    .search-box button {
      background: none;
      border: none;
      cursor: pointer
    }

    .hamburger {
      display: none;
      font-size: 26px;
      color: #333;
      cursor: pointer
    }

    /* HERO */
    .hero {
      background: linear-gradient(rgba(0, 0, 0, .5), rgba(0, 0, 0, .5)), url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f');
      background-size: cover;
      background-position: center;
      padding: 70px 20px;
      text-align: center;
      color: #fff
    }

    .hero h2 {
      font-size: 46px;
      margin-bottom: 15px
    }

    .hero p {
      font-size: 20px;
      max-width: 800px;
      margin: auto
    }

    .hero .btn {
      display: inline-block;
      margin-top: 30px;
      padding: 14px 32px;
      background: #ffc107;
      color: #000;
      font-weight: bold;
      border-radius: 6px
    }

    /* SECTIONS */
    .section {
      padding: 5px 30px
    }

    h3 {
      text-align: center;
      font-size: 32px;
      color: #1e88e5;
      margin-bottom: 20px
    }

    /* SCROLL */
    .scroll-container {
      display: flex;
      gap: 15px;
      overflow-x: auto;
      scrollbar-width: none
    }

    .scroll-container::-webkit-scrollbar {
      display: none
    }

    /* COURSE CARD */
    .card-link {
      flex: 0 0 220px;
      border-radius: 14px;
      overflow: hidden;
      box-shadow: 0 6px 18px rgba(0, 0, 0, .15);
      position: relative
    }

    .card-link img {
      width: 100%;
      height: 220px;
      object-fit: cover
    }

    .overlay {
      position: absolute;
      bottom: 0;
      width: 100%;
      padding: 10px;
      background: rgba(0, 0, 0, .55);
      color: #fff;
      text-align: center;
      font-weight: bold
    }

    .badge {
      position: absolute;
      top: 10px;
      right: 10px;
      background: #f59e0b;
      color: #fff;
      font-size: 11px;
      padding: 4px 8px;
      border-radius: 4px
    }

    /* PRODUCT CARD */
    .products-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      margin-top: 20px;
      justify-content: center
    }

    .product-card {
      flex: 0 0 170px;
      background: #fff;
      padding: 10px;
      text-align: center;
      box-shadow: 0 5px 15px rgba(0, 0, 0, .12);
      border-radius: 10px
    }

    .product-card img {
      width: 100%;
      height: 120px;
      object-fit: cover;
      border-radius: 6px
    }

    .product-card h4 {
      font-size: 14px;
      color: #1e88e5
    }

    .product-card p {
      font-size: 13px;
      color: #555;
      margin: 5px 0
    }

    .product-price {
      font-weight: bold;
      color: #000;
      margin: 5px 0
    }

    .product-actions {
      display: flex;
      justify-content: center;
      gap: 6px;
      margin-top: 5px
    }

    .product-actions a {
      font-size: 13px;
      padding: 4px 8px;
      background: #1e88e5;
      color: #fff;
      border-radius: 4px;
      text-decoration: none
    }

    /* FOOTER */
    footer {
      background: #1e88e5;
      color: #fff;
      text-align: center;
      padding: 25px;
      margin-top: 50px
    }

    /* MOBILE */
    @media(max-width:768px) {
      .nav-links {
        position: absolute;
        top: 65px;
        left: 0;
        width: 100%;
        background: #fff;
        flex-direction: column;
        max-height: 0;
        overflow: hidden;
        transition: .3s
      }

      .nav-links a {
        padding: 12px 20px;
        color: #333;
        border-bottom: 1px solid #eee
      }

      .nav-links.active {
        max-height: 400px
      }

      .hamburger {
        display: block
      }
    }

    html {
      scroll-behavior: smooth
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

  <section class="hero">
    <h2>Learn & Shop Online Easily</h2>
    <p>Empowering skills, building technology and driving innovation in Tanzania.</p>
    <a href="#courses" class="btn">Get Started</a>
  </section>

  <section class="section" id="courses">
    <h3>Our Popular Courses</h3>
    <div class="scroll-container">
      <?php if($courses && $courses->num_rows>0){ while($c=$courses->fetch_assoc()){ ?>
      <a href="course_details.php?id=<?=$c['id']?>" class="card-link">
        <img src="uploads/<?=$c['image']?>">
        <div class="overlay">
          <?=$c['title']?>
        </div>
        <?php if($c['badge']){ ?>
        <div class="badge">
          <?=$c['badge']?>
        </div>
        <?php } ?>
      </a>
      <?php }} ?>
    </div>
  </section>

  <section class="section" id="products">
    <h3>Our Products</h3>
    <div class="products-grid">
      <?php if($products && $products->num_rows>0){ while($p = $products->fetch_assoc()){ ?>
      <div class="product-card">
        <img src="uploads/<?= $p['image1'] ?: 'https://via.placeholder.com/400x250' ?>">
        <h4>
          <?= htmlspecialchars($p['name']) ?>
        </h4>
        <p>
          <?= substr(strip_tags($p['description']),0,90) ?>...
        </p>
        <div class="product-price">TZS
          <?= number_format($p['current_price']) ?>
        </div>
        <div class="product-actions">
          <a href="product_details.php?id=<?= $p['id'] ?>">Details</a>
          <a href="https://wa.me/255758345205?text=Hello%20I%20want%20<?= urlencode($p['name']) ?>"
            target="_blank">Order</a>
        </div>
      </div>
      <?php }} ?>
    </div>
  </section>

  <footer>
    © 2025 <b>Somanet Technologies Limited</b><br>
    Dar es Salaam, Tanzania | info@somanettech.co.tz
  </footer>

  <script>
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('nav-links');
    hamburger.onclick = () => navLinks.classList.toggle('active');
  </script>

</body>

</html>