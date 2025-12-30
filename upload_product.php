<?php
session_start();
if (empty($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

/* ================= DB CONNECTION ================= */
$conn = new mysqli("localhost","root","","somanet_tech");
if($conn->connect_error) die("Database Error");

/* ================= DELETE PRODUCT ================= */
if(isset($_GET['delete_id'])){
    $id = intval($_GET['delete_id']);

    $res = $conn->query("SELECT image1,image2,image3 FROM products WHERE id=$id");
    if($res && $res->num_rows){
        $row = $res->fetch_assoc();
        foreach(['image1','image2','image3'] as $img){
            if(!empty($row[$img]) && file_exists("uploads/".$row[$img])){
                unlink("uploads/".$row[$img]);
            }
        }
        $conn->query("DELETE FROM products WHERE id=$id");
    }
    header("Location: upload_product.php");
    exit;
}

/* ================= UPLOAD PRODUCT ================= */
$message = "";
if($_SERVER['REQUEST_METHOD']=="POST"){
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $current_price = floatval($_POST['current_price']);
    $original_price = floatval($_POST['original_price'] ?? 0);

    if(!is_dir("uploads")) mkdir("uploads");

    function uploadImg($file){
        if($file['error'] === 0){
            $newName = time()."_".$file['name'];
            move_uploaded_file($file['tmp_name'], "uploads/".$newName);
            return $newName;
        }
        return "";
    }

    $img1 = uploadImg($_FILES['image1']);
    $img2 = uploadImg($_FILES['image2']);
    $img3 = uploadImg($_FILES['image3']);

    $stmt = $conn->prepare(
        "INSERT INTO products(name,description,current_price,original_price,image1,image2,image3,created_at)
         VALUES(?,?,?,?,?,?,?,NOW())"
    );
    $stmt->bind_param("ssddsss",$name,$desc,$current_price,$original_price,$img1,$img2,$img3);
    $stmt->execute();

    $message = "✔ Product uploaded successfully!";
}

/* ================= GET PRODUCTS ================= */
$products = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" type="image/png" sizes="48x48" href="image/somanet_tech.png">
    <meta charset="UTF-8">
    <title>Upload Products | Somanet Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Segoe UI, Arial, sans-serif;
        }

        body {
            background: #f4f6f8;
            display: flex;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: #0b3c5d;
            min-height: 100vh;
            padding: 25px 15px;
            color: #fff;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px
        }

        .sidebar a {
            display: block;
            padding: 12px 15px;
            margin-bottom: 10px;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            transition: .3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #1e90ff
        }

        /* MAIN */
        .main {
            flex: 1;
            padding: 25px
        }

        /* TOPBAR */
        .topbar {
            background: #fff;
            padding: 15px 20px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .1);
            margin-bottom: 25px;
        }

        .logout {
            background: #ff4757;
            color: #fff;
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        .logout:hover {
            opacity: .85
        }

        /* MESSAGE */
        .message {
            margin-bottom: 15px;
            padding: 10px;
            background: #eaffea;
            color: #0a7a0a;
            border-radius: 6px;
            font-weight: bold
        }

        /* FORM */
        form {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .1);
            margin-bottom: 30px;
        }

        input,
        textarea,
        button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            background: #0b5ed7;
            color: #fff;
            border: none;
            font-weight: bold;
            cursor: pointer;
            transition: .3s;
        }

        button:hover {
            background: #084298
        }

        /* PRODUCTS GRID */
        .products {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .card {
            background: #fff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .1);
        }

        .card h4 {
            margin-bottom: 10px;
            font-size: 16px;
            color: #1e88e5;
        }

        .thumbs img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 6px;
            margin-right: 5px;
            cursor: pointer;
        }

        .actions a {
            display: inline-block;
            margin-top: 10px;
            color: red;
            text-decoration: none;
            font-weight: bold;
        }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, .8);
            z-index: 1000;
        }

        .modal img {
            max-width: 90%;
            margin: 5% auto;
            display: block;
            border-radius: 10px;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            margin-top: 40px;
            color: #777;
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

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="logo">
            <img src="image/somanet_tech.png" alt="Somanet">
            <span>somanet_tech</span>
        </div>

        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="users.php">👥 Users</a>
        <a href="admin_contact.php" class="active">📩 Contact Messages</a>
        <a href="upload_product.php">➕ Add Products</a>
        <a href="uproad_corse.php">➕ Upload Courses</a>
        <a href="media.php">🎥 Media</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <!-- MAIN -->
    <div class="main">

        <div class="topbar">
            <h1>Welcome,
                <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?> 👋
            </h1>
            <a href="logout.php" class="logout">Logout</a>
        </div>

        <?php if($message): ?>
        <div class="message">
            <?= $message ?>
        </div>
        <?php endif; ?>

        <!-- UPLOAD FORM -->
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Product Name" required>
            <textarea name="description" placeholder="Product Description" required></textarea>
            <input type="number" step="0.01" name="current_price" placeholder="Current Price (Tsh)" required>
            <input type="number" step="0.01" name="original_price" placeholder="Original Price (Tsh)">
            <input type="file" name="image1" required>
            <input type="file" name="image2">
            <input type="file" name="image3">
            <button>Save Product</button>
        </form>

        <!-- PRODUCTS GRID -->
        <div class="products">
            <?php while($p = $products->fetch_assoc()): ?>
            <div class="card">
                <h4>
                    <?= htmlspecialchars($p['name']) ?>
                </h4>
                <div class="thumbs">
                    <?php foreach(['image1','image2','image3'] as $img):
            if(!empty($p[$img])): ?>
                    <img src="uploads/<?= $p[$img] ?>" onclick="viewImg(this.src)">
                    <?php endif; endforeach; ?>
                </div>
                <p>
                    <?= htmlspecialchars($p['description']) ?>
                </p>
                <p><strong>Current Price:</strong> Tsh
                    <?= number_format($p['current_price']) ?>
                    <?php if(!empty($p['original_price'])): ?>
                    | <del>Tsh
                        <?= number_format($p['original_price']) ?>
                    </del>
                    <?php endif; ?>
                </p>
                <div class="actions">
                    <a href="?delete_id=<?= $p['id'] ?>"
                        onclick="return confirm('Are you sure you want to delete this product?')">🗑 Delete</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <div class="footer">
            &copy;
            <?= date("Y") ?> Somanet L.T.D | Admin Panel
        </div>

    </div>

    <!-- IMAGE MODAL -->
    <div class="modal" id="modal" onclick="this.style.display='none'">
        <img id="modalImg">
    </div>

    <script>
        function viewImg(src) {
            document.getElementById('modal').style.display = 'block';
            document.getElementById('modalImg').src = src;
        }
    </script>

</body>

</html>