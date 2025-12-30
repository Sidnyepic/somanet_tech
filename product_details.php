<?php
$conn = new mysqli("localhost","root","","somanet_tech");
if($conn->connect_error) die("Database Error");

if(!isset($_GET['id'])) die("Product not found");
$id = intval($_GET['id']);

$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
$all = $conn->query("SELECT * FROM products WHERE id!=$id ORDER BY id DESC");

/* COMPANY INFO */
$company_phone = "255758345205";
$company_email = "info@somanettech.co.tz";
$company_address = "Makumbusho, Dar es Salaam, Tanzania";

/* SAVE ORDER */
$order_success = false;
$order_error = '';
if($_SERVER['REQUEST_METHOD']=="POST"){
    $stmt = $conn->prepare(
        "INSERT INTO orders
        (product_id,product_name,customer_name,phone,national_id,location,quantity,payment_method,message)
        VALUES (?,?,?,?,?,?,?,?,?)"
    );

    if($stmt){
        $stmt->bind_param(
            "isssssiss",
            $id,
            $product['name'],
            $_POST['name'],
            $_POST['phone'],
            $_POST['nid'],
            $_POST['location'],
            $_POST['qty'],
            $_POST['payment'],
            $_POST['message']
        );

        if($stmt->execute()){
            $order_success = true;
        } else {
            $order_error = "Database error: ".$stmt->error;
        }

        $stmt->close();
    } else {
        $order_error = "Prepare failed: ".$conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <link rel="icon" type="image/png" sizes="48x48" href="image/somanet_tech.png">
  <meta charset="UTF-8">
  <title>
    <?= htmlspecialchars($product['name']) ?> | Somanet Tech
  </title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif
    }

    body {
      margin: 0;
      background: #f4f6f8;
      color: #333
    }

    a {
      text-decoration: none
    }

    /* NAV */
    .top-nav {
      background: #a20000;
      position: sticky;
      top: 0;
      z-index: 1000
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
      gap: 10px;
      align-items: center;
      color: #fff;
      font-weight: 700
    }

    .logo img {
      height: 36px
    }

    .nav-links {
      display: flex;
      gap: 25px
    }

    .nav-links a {
      color: #fff
    }

    .hamburger {
      display: none;
      color: #fff;
      font-size: 26px;
      cursor: pointer
    }

    /* PRODUCT */
    .container {
      max-width: 1100px;
      margin: auto;
      padding: 30px
    }

    .product-box {
      background: #fff;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 30px;
      padding: 20px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, .1)
    }

    .product-images img {
      width: 100%;
      height: 300px;
      object-fit: cover;
      border-radius: 5px
    }

    .thumbs {
      display: flex;
      gap: 10px;
      margin-top: 10px
    }

    .thumbs img {
      width: 70px;
      height: 70px;
      object-fit: cover;
      cursor: pointer;
      border: 1px solid #ccc;
      border-radius: 4px
    }

    .price {
      color: #0a7a0a;
      font-size: 24px;
      font-weight: bold
    }

    .old-price {
      text-decoration: line-through;
      color: #777
    }

    .order-btn {
      margin-top: 15px;
      background: #25d366;
      color: #fff;
      padding: 12px 20px;
      display: inline-block;
      font-weight: 600;
      cursor: pointer;
      border-radius: 4px
    }

    /* CONTACT */
    .contact-box {
      margin-top: 20px;
      background: #f8f9fa;
      padding: 15px;
      border-radius: 5px
    }

    .contact-box a {
      display: block;
      color: #0b5ed7;
      margin-bottom: 6px
    }

    /* MODAL */
    .order-modal {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, .6);
      display: none;
      align-items: center;
      justify-content: center
    }

    .order-box {
      background: #fff;
      width: 100%;
      max-width: 420px;
      padding: 20px;
      border-radius: 6px
    }

    .order-box input,
    textarea,
    select {
      width: 100%;
      padding: 10px;
      margin-bottom: 10px;
      border: 1px solid #ccc;
      border-radius: 4px
    }

    .order-actions {
      display: flex;
      gap: 10px
    }

    .submit {
      background: #25d366;
      color: #fff;
      border: none;
      padding: 10px;
      font-weight: 600;
      border-radius: 4px
    }

    .cancel {
      background: #ccc;
      border: none;
      padding: 10px;
      border-radius: 4px
    }

    /* OTHER PRODUCTS */
    .all-products {
      max-width: 1200px;
      margin: 40px auto;
      padding: 0 20px
    }

    .scroll-wrapper {
      display: grid;
      grid-auto-flow: column;
      grid-template-rows: repeat(2, 1fr);
      gap: 15px;
      overflow-x: auto;
      padding-bottom: 10px
    }

    .card {
      min-width: 230px;
      background: #fff;
      padding: 12px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, .08);
      cursor: pointer;
      transition: transform 0.2s, box-shadow 0.2s;
      border-radius: 5px
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, .2)
    }

    .card img {
      width: 100%;
      height: 140px;
      object-fit: cover;
      border-radius: 5px
    }

    .card h4 {
      margin: 10px 0 5px 0
    }

    .card p {
      margin: 0
    }

    /* FOOTER */
    footer {
      background: #1e88e5;
      color: #fff;
      text-align: center;
      padding: 25px
    }

    /* MOBILE */
    @media(max-width:768px) {
      .product-box {
        grid-template-columns: 1fr
      }

      .nav-links {
        display: none;
        position: absolute;
        top: 60px;
        left: 0;
        width: 100%;
        background: #a20000;
        flex-direction: column;
        padding: 20px
      }

      .nav-links.active {
        display: flex
      }

      .hamburger {
        display: block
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
      <nav class="nav-links" id="navLinks">
        <a href="index.php">Home</a>
        <a href="display_pro.php"><b>Products</b></a>
        <a href="service.php">Services</a>
        <a href="contact_us.php">Contact</a>
      </nav>
      <div class="hamburger" onclick="toggleMenu()">☰</div>
    </div>
  </header>

  <div class="container">
    <div class="product-box">

      <div class="product-images">
        <img id="mainImg" src="uploads/<?= $product['image1'] ?>">
        <div class="thumbs">
          <?php foreach(['image1','image2','image3'] as $img): if(!empty($product[$img])): ?>
          <img src="uploads/<?= $product[$img] ?>" onclick="mainImg.src=this.src">
          <?php endif; endforeach; ?>
        </div>
      </div>

      <div>
        <h2>
          <?= htmlspecialchars($product['name']) ?>
        </h2>
        <div class="price">TZS
          <?= number_format($product['current_price']) ?>
        </div>
        <?php if($product['original_price']): ?>
        <div class="old-price">TZS
          <?= number_format($product['original_price']) ?>
        </div>
        <?php endif; ?>
        <p>
          <?= nl2br($product['description']) ?>
        </p>

        <div class="order-btn" onclick="openOrder()">Order Now</div>

        <?php if($order_success): ?>
        <p style="color:green;font-weight:bold;">Your order has been successfully submitted!</p>
        <?php elseif($order_error): ?>
        <p style="color:red;font-weight:bold;">
          <?= $order_error ?>
        </p>
        <?php endif; ?>

        <div class="contact-box">
          <a href="tel:+<?= $company_phone ?>">📞 +
            <?= $company_phone ?>
          </a>
          <a href="mailto:<?= $company_email ?>">📧
            <?= $company_email ?>
          </a>
          <p>📍
            <?= $company_address ?>
          </p>
        </div>
      </div>

    </div>
  </div>

  <!-- ORDER MODAL -->
  <div class="order-modal" id="orderModal">
    <div class="order-box">
      <h3>Place Order</h3>
      <form method="post">
        <input name="name" required placeholder="Full Name">
        <input name="phone" required placeholder="Phone Number">
        <input name="nid" required placeholder="National ID (NIDA)">
        <input type="number" name="qty" value="1" min="1">
        <textarea name="location" required placeholder="Your Location"></textarea>
        <select name="payment" required>
          <option value="">Payment Method</option>
          <option>Cash on Delivery</option>
          <option>Mobile Money</option>
          <option>Bank Transfer</option>
        </select>
        <textarea name="message" placeholder="Message"></textarea>
        <div class="order-actions">
          <button class="submit" type="submit">Submit Order</button>
          <button class="cancel" type="button" onclick="closeOrder()">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <!-- OTHER PRODUCTS -->
  <div class="all-products">
    <h2>Other Products</h2>
    <div class="scroll-wrapper">
      <?php while($p=$all->fetch_assoc()): ?>
      <div class="card" onclick="window.location='product_details.php?id=<?= $p['id'] ?>'">
        <img src="uploads/<?= $p['image1'] ?>" alt="<?= htmlspecialchars($p['name']) ?>">
        <h4>
          <?= htmlspecialchars($p['name']) ?>
        </h4>
        <p><b>TZS
            <?= number_format($p['current_price']) ?>
          </b></p>
        <p style="font-size:14px;color:#555;">
          <?= substr($p['description'],0,70) ?>...
        </p>
      </div>
      <?php endwhile; ?>
    </div>
  </div>


  <footer>
    ©
    <?= date("Y") ?> <b>Somanet Technologies Limited</b><br>
    Dar es Salaam, Tanzania
  </footer>

  <script>
    function toggleMenu() { document.getElementById('navLinks').classList.toggle("active") }
    function openOrder() { document.getElementById('orderModal').style.display = "flex" }
    function closeOrder() { document.getElementById('orderModal').style.display = "none" }
  </script>

</body>

</html>