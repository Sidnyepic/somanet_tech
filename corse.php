<?php
session_start();
$conn = new mysqli("localhost","root","","somanet_tech");
if($conn->connect_error) die("Database connection failed: ".$conn->connect_error);

// Get courses
$courses = $conn->query("SELECT * FROM courses ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Somanet L.T.D | Courses</title>
  <link rel="icon" type="image/png" sizes="48x48" href="image/somanet_tech.png">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background: #f5f5f7;
      color: #333;
    }

    /* HEADER */
    .top-nav {
      background: #fff;
      border-bottom: 1px solid #e5e7eb;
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
      justify-content: space-between;
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
      font-weight: 700;
      font-size: 18px;
    }

    .logo img {
      height: 36px;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 28px;
      justify-content: center;
      flex: 1;
    }

    .nav-links a {
      color: #111;
      font-size: 15px;
      font-weight: 500;
      text-decoration: none;
    }

    .nav-links a:hover {
      color: #d32f2f;
    }

    .search-box {
      display: flex;
      align-items: center;
      border: 1px solid #ccc;
      border-radius: 20px;
      padding: 5px 10px;
    }

    .search-box input {
      border: none;
      outline: none;
      width: 140px;
      font-size: 14px;
    }

    .search-box button {
      border: none;
      background: none;
      cursor: pointer;
      font-size: 16px;
    }

    .hamburger {
      display: none;
      font-size: 28px;
      cursor: pointer;
    }

    /* HERO */
    .hero {
      background: linear-gradient(rgba(0, 0, 0, .4), rgba(0, 0, 0, .4)), url('image/1.png');
      background-size: cover;
      background-position: center;
      color: #fff;
      padding: 120px 20px;
      text-align: center;
    }

    .hero h2 {
      font-size: 48px;
      margin-bottom: 20px;
    }

    .hero p {
      font-size: 20px;
      max-width: 800px;
      margin: auto;
      line-height: 1.6;
    }

    .hero .btn {
      display: inline-block;
      margin-top: 30px;
      padding: 14px 30px;
      background: #ffc107;
      color: #000;
      font-weight: bold;
      text-decoration: none;
    }

    /* COURSES WRAPPER */
    .courses-wrapper {
      display: flex;
      max-width: 1300px;
      margin: auto;
      padding: 50px 20px;
      gap: 20px;
    }

    /* LEFT GRID */
    .courses-grid {
      flex: 1;
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
      border-right: 1px solid #ccc;
      padding-right: 20px;
    }

    .card-link {
      background: #fff;
      overflow: hidden;
      box-shadow: 0 6px 18px rgba(0, 0, 0, .12);
      cursor: pointer;
      transition: transform .3s, box-shadow .3s;
      text-align: center;
      position: relative;
      border-radius: 12px;
    }

    .card-link:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 30px rgba(0, 0, 0, .2);
    }

    .card-link img {
      width: 100%;
      height: 140px;
      object-fit: cover;
      border-radius: 12px;
      cursor: pointer;
    }

    .card-link .overlay {
      padding: 10px;
      font-weight: bold;
      font-size: 16px;
      background: #0b5ed7;
      color: #fff;
      border-radius: 0 0 12px 12px;
      cursor: pointer;
    }

    .card-link .badge {
      position: absolute;
      top: 10px;
      right: 10px;
      background: #f59e0b;
      font-size: 12px;
      padding: 4px 8px;
      color: #fff;
      border-radius: 6px;
    }

    /* RIGHT DETAILS (SIDEBAR) */
    .course-details {
      flex: 0 0 30%;
      background: #fff;
      padding: 15px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, .12);
      position: sticky;
      top: 80px;
      border-radius: 12px;
    }

    .course-details h2 {
      color: #a20000;
      margin-bottom: 8px;
      font-size: 18px;
    }

    .course-details p {
      font-size: 14px;
      line-height: 1.4;
      margin-bottom: 10px;
    }

    .course-details .cta {
      display: inline-block;
      padding: 8px 12px;
      background: #0b5ed7;
      color: #fff;
      text-decoration: none;
      font-size: 13px;
      transition: background .3s;
      border-radius: 8px;
    }

    .course-details .cta:hover {
      background: #094bb5;
    }

    /* FOOTER */
    footer {
      background: #1e88e5;
      color: #fff;
      text-align: center;
      padding: 25px;
      margin-top: 50px;
    }

    /* MOBILE */
    @media(max-width:900px) {
      .courses-wrapper {
        flex-direction: column;
      }

      .courses-grid {
        grid-template-columns: 1fr;
        border-right: none;
        padding-right: 0;
        margin-bottom: 20px;
      }

      .course-details {
        flex: 1;
        margin-top: 20px;
      }

      .hamburger {
        display: block;
      }

      .nav-links {
        display: none;
        flex-direction: column;
        position: absolute;
        top: 60px;
        left: 0;
        width: 100%;
        background: #fff;
        box-shadow: 0 4px 10px rgba(0, 0, 0, .1);
        padding: 10px 0;
      }

      .nav-links.active {
        display: flex;
      }

      .nav-links a {
        padding: 10px 20px;
      }
    }
  </style>
</head>

<body>
  <header class="top-nav">
    <div class="nav-container">
      <div class="logo"><img src="image/somanet_tech.png" alt="Somanet Tech"><span>Somanet Tech</span></div>
      <nav class="nav-links" id="nav-links">
        <a href="index.php">Home</a>
        <a href="corse.php"><b>Courses</b></a>
        <a href="display_pro.php">Products</a>
        <a href="about_us.php">About</a>
        <a href="contact_us.php">Contact</a>
        <a href="login.php"><b>Login</b></a>
      </nav>
      <div class="search-box">
        <input type="text" placeholder="Search / Filter">
        <button>🔍</button>
      </div>
      <div class="hamburger" id="hamburger">&#9776;</div>
    </div>
  </header>

  <script>
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('nav-links');
    hamburger.addEventListener('click', () => { navLinks.classList.toggle('active'); });
  </script>

  <section class="hero">
    <h2>Learn Anywhere, Anytime</h2>
    <p>Professional ICT, Programming & Networking courses designed to unlock your digital potential.</p>
    <a href="#courses" class="btn">Explore Courses</a>
  </section>

  <section class="courses-wrapper">
    <div class="courses-grid">
      <?php if($courses && $courses->num_rows>0){ while($c=$courses->fetch_assoc()){ ?>
      <div class="card-link" data-id="<?=$c['id']?>" data-title="<?=htmlspecialchars($c['title'])?>"
        data-desc="<?=htmlspecialchars($c['meta'])?>">
        <?php if($c['image']): ?>
        <img src="uploads/<?=$c['image']?>" alt="<?=htmlspecialchars($c['title'])?>">
        <?php else: ?>
        <img src="https://via.placeholder.com/220x140?text=No+Image" alt="No Image">
        <?php endif; ?>
        <div class="overlay">
          <?=htmlspecialchars($c['title'])?>
        </div>
        <?php if($c['badge']): ?>
        <div class="badge">
          <?=htmlspecialchars($c['badge'])?>
        </div>
        <?php endif; ?>
      </div>
      <?php }} ?>
    </div>

    <div class="course-details">
      <h2>Select a course</h2>
      <p>Click on a course to view a short snippet here.</p>
      <a href="#" class="cta">See More</a>
    </div>
  </section>

  <script>
    const cards = document.querySelectorAll('.card-link');
    const details = document.querySelector('.course-details');
    const cta = details.querySelector('.cta');

    cards.forEach(card => {
      const goToCourse = () => { window.location.href = 'course_details.php?id=' + card.dataset.id; };
      card.querySelector('img').addEventListener('click', goToCourse);
      card.querySelector('.overlay').addEventListener('click', goToCourse);

      card.addEventListener('mouseenter', () => {
        let snippet = card.dataset.desc.length > 80 ? card.dataset.desc.substring(0, 80) + '...' : card.dataset.desc;
        details.querySelector('h2').textContent = card.dataset.title;
        details.querySelector('p').textContent = snippet;
        cta.href = 'course_details.php?id=' + card.dataset.id;
      });
    });
  </script>

  <footer>
    © 2025 <b>Somanet Technologies Limited</b><br>
    Dar es Salaam, Tanzania | info@somanettech.co.tz
  </footer>
</body>

</html>