<?php
// contact.php
$conn = new mysqli("localhost","root","", "somanet_tech");
if($conn->connect_error) die("Database connection failed: ".$conn->connect_error);

$success = "";
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $message = trim($_POST['message']);

    $stmt = $conn->prepare("INSERT INTO contact_messages (name,email,phone,message) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss",$name,$email,$phone,$message);
    $stmt->execute();
    $stmt->close();

    $success = "Your message has been sent successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <link rel="icon" type="image/png" sizes="48x48" href="image/somanet_tech.png">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Somanet Contact Us</title>
  <link rel="icon" type="image/somanet_tech.png" href="favicon.png">


  <style>
    /* ===== GLOBAL ===== */
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: #ffffffff;
      color: #333;
    }

    a {
      text-decoration: none
    }

    /* ===== NAVIGATION ===== */
    .top-nav {
      background: #e5e7eb;
      border-bottom: 1px solid #e5e7eb;
    }

    .nav-container {
      max-width: 1300px;
      margin: auto;
      padding: 14px 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo {
      font-size: 20px;
      font-weight: 700;
      color: #0b5ed7;
    }

    .nav-links {
      display: flex;
      gap: 25px;
    }

    .nav-links a {
      color: #0b5ed7;
      font-weight: 500;
    }

    .nav-links a:hover {
      color: #0a1e3dff;
    }

    /* ===== PAGE ===== */
    .container {
      max-width: 1100px;
      margin: auto;
      padding: 50px 20px;
    }

    h2 {
      text-align: center;
      font-size: 34px;
      color: #0b5ed7;
      margin-bottom: 35px;
    }

    /* ===== GRID ===== */
    .contact-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 40px;
    }

    /* ===== CARDS ===== */
    .contact-form,
    .contact-info {
      /* background: #fff; */
      padding: 40px 35px;
      /* border-radius: 16px; */
      /* box-shadow: 0 15px 35px rgba(0, 0, 0, .08); */
    }

    /* ===== FORM ===== */
    label {
      margin-top: 18px;
      display: block;
      font-weight: 600;
      color: #0b5ed7;
    }

    input,
    textarea {
      width: 100%;
      padding: 14px 16px;
      margin-top: 6px;
      font-size: 15px;
      border: 2px solid #d1d5db;
      border-radius: 12px;
    }

    input:focus,
    textarea:focus {
      outline: none;
      border-color: #0b5ed7;
    }

    /* ===== BUTTON ===== */
    button {
      margin-top: 25px;
      padding: 14px;
      width: 100%;
      background: #0b5ed7;
      color: #fff;
      border: none;
      border-radius: 14px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
    }

    button:hover {
      background: #084298;
    }

    /* ===== SUCCESS ===== */
    .success-msg {
      text-align: center;
      background: #e7f5ea;
      color: #2e7d32;
      padding: 12px;
      border-radius: 10px;
      font-weight: 600;
      margin-bottom: 25px;
    }

    /* ===== MAP ===== */
    iframe {
      width: 100%;
      height: 280px;
      border-radius: 14px;
      border: 0;
      margin-top: 20px;
    }

    /* ===== RESPONSIVE ===== */
    @media(max-width:900px) {
      .contact-grid {
        grid-template-columns: 1fr;
      }
    }

    /* ===== FOOTER ===== */
    footer {
      background: #0b5ed7;
      color: #fff;
      text-align: center;
      padding: 30px;
      margin-top: 60px;
    }

    /* Hamburger menu */
    .hamburger {
      display: none;
      font-size: 28px;
      cursor: pointer;
    }

    @media screen and (max-width: 768px) {
      .nav-links {
        position: fixed;
        top: 60px;
        right: -100%;
        width: 200px;
        height: calc(100% - 60px);
        background: #fff;
        flex-direction: column;
        align-items: flex-start;
        padding: 20px;
        gap: 15px;
        box-shadow: -2px 0 5px rgba(0, 0, 0, 0.1);
        transition: right 0.3s ease;
        z-index: 999;
      }

      .nav-links.active {
        right: 0;
      }

      .nav-links a {
        font-size: 16px;
        width: 100%;
      }

      .dropdown-menu {
        position: relative;
        top: 0;
        left: 0;
        box-shadow: none;
        display: none;
        width: 100%;
      }

      .dropdown:hover .dropdown-menu {
        display: block;
      }

      .hamburger {
        display: block;
      }
    }

    /* ===== LOGO STYLE ===== */
    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 20px;
      font-weight: 700;
      color: #0b5ed7;
      cursor: pointer;
    }

    .logo img {
      height: 42px;
      width: auto;
      border-radius: 8px;
      transition: 0.3s ease;
    }

    .logo span {
      font-size: 20px;
      font-weight: 700;
      letter-spacing: 0.5px;
    }

    /* Hover effect */
    .logo:hover img {
      transform: scale(1.08);
    }

    /* ===== MOBILE ===== */
    @media(max-width:768px) {
      .logo img {
        height: 36px;
      }

      .logo span {
        font-size: 18px;
      }
    }
  </style>
</head>

<body>

  <header class="top-nav">
    <div class="nav-container">

      <div class="logo">
        <img src="image/somanet_tech.png" alt="Somanet">
        <span>somanet_tech</span>
      </div>

      <nav class="nav-links" id="nav-links">
        <a href="index.php">Home</a>
        <div class="dropdown">
          <a href="corse.php">Courses </a>
          <div class="dropdown-menu">

          </div>
        </div>
        <a href="display_pro.php">Products</a>
        <a href="about_us.php">About Us</a>
        <a href="contact_us.php">Contact</a>
        <a href="login.php"><b>Login</b></a>
      </nav>

      <div class="hamburger" id="hamburger">&#9776;</div>
    </div>
  </header>

  <script>
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('nav-links');
    hamburger.addEventListener('click', () => { navLinks.classList.toggle('active'); });
  </script>

  <div class="container">
    <!-- <h2>Contact Us</h2> -->


    <!-- <?php if($success){ echo "<div class='success-msg'>$success</div>"; } ?> -->
    <div class="contact-grid">

      <div class="contact-form">
        <form method="POST">
          <label>Full Name</label>
          <input type="text" name="name" required>

          <label>Email</label>
          <input type="email" name="email" required>

          <label>Phone</label>
          <input type="tel" name="phone" required>

          <label>Message</label>
          <textarea name="message" rows="5" required></textarea>

          <button type="submit">Send Message</button>
        </form>
      </div>

      <div class="contact-info">
        <img src="image/network.jpg" alt="Contact Image" style="height:200px; width:400px;border-radius:16px;">

        <h3>Contact Information</h3>
        <p><b>Email:</b> info@somanettech.co.tz</p>
        <p><b>Phone:</b> +255758345205</p>
        <p><b>Office Address:</b> Makumbusho, Dar es Salaam, Tanzania</p>
        <p><b>Website:</b> <a href="https://somanettech.co.tz" target="_blank">https://somanettech.co.tz</a></p>
      </div>
    </div>

  </div>

  <style>
    .contact-card {
      display: flex;
      flex-direction: column;
      gap: 20px;
      background: #fff;
      border: 2px solid #0b5ed7;
      border-radius: 16px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
      padding: 25px;
      margin-bottom: 40px;
      transition: 0.3s;
    }

    .contact-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 18px 35px rgba(0, 0, 0, 0.12);
    }

    .contact-card .contact-image img {
      width: 100%;
      border-radius: 16px;
      object-fit: cover;
      max-height: 300px;
    }

    .contact-card .contact-info {
      text-align: center;
    }

    .contact-card .contact-info h3 {
      color: #0b5ed7;
      font-size: 24px;
      margin-bottom: 15px;
    }

    .contact-card .contact-info p {
      font-size: 16px;
      line-height: 1.6;
    }

    .contact-card .contact-info a {
      color: #0b5ed7;
      text-decoration: none;
    }

    .contact-card .contact-info a:hover {
      text-decoration: underline;
    }
  </style>

  </div>


  </div>

  </div>
  </div>
  <footer>
    <?php
$company = "Somanet Technologies Limited";
$year = date("Y"); // Inatoa mwaka wa sasa automatically
$city = "Dar es Salaam, Tanzania";
$email = "info@somanettech.co.tz";
?>
    ©
    <?=$year?> <b>
      <?=$company?>
    </b><br>
    <?=$city?> | <a href="mailto:<?=$email?>">
      <?=$email?>
    </a>
  </footer>



</body>

</html>