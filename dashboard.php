<?php
session_start();

/* ================= SESSION CHECK ================= */
if (empty($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

/* ================= DATABASE CONNECTION ================= */
$conn = new mysqli("localhost", "root", "", "somanet_tech");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

/* ================= SAFE COUNTS FUNCTION ================= */
function countData($conn, $table){
    $sql = "SELECT COUNT(*) AS total FROM $table";
    $res = $conn->query($sql);
    if(!$res) return 0;
    $row = $res->fetch_assoc();
    return $row['total'] ?? 0;
}

/* ================= DASHBOARD COUNTS ================= */
$users_count    = countData($conn, "users");
$products_count = countData($conn, "products");
$courses_count  = countData($conn, "courses");
$media_count    = countData($conn, "media");

/* ================= RECENT UPLOADS ================= */
$recent = $conn->query("SELECT title,type,created_at FROM media ORDER BY id DESC LIMIT 5");
if(!$recent) $recent = [];

/* ================= ADD NEW USER ================= */
$message = "";
if(isset($_POST['add_user'])){
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = $_POST['role'] ?? '';

    if($name && $email && $password && $role){
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)");
        if($stmt){
            $stmt->bind_param("ssss",$name,$email,$hashed,$role);
            if($stmt->execute()){
                $message = "User imeongezwa kwa mafanikio!";
            } else {
                $message = "Tatizo: ".$stmt->error;
            }
        } else {
            $message = "Tatizo la query: ".$conn->error;
        }
    } else {
        $message = "Tafadhali jaza fomu yote!";
    }
}

/* ================= GET ALL USERS ================= */
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
if(!$users) $users = [];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" type="image/png" sizes="48x48" href="image/somanet_tech.png">
    <meta charset="UTF-8">
    <title>Admin Dashboard | Somanet</title>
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
            margin-bottom: 30px;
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

        .sidebar a:hover {
            background: #1e90ff;
        }

        /* MAIN */
        .main {
            flex: 1;
            padding: 25px;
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
        }

        /* STATS */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .1);
            text-align: center;
        }

        .card h2 {
            font-size: 36px;
            color: #1e90ff;
        }

        .card p {
            margin-top: 10px;
            color: #555;
            font-size: 18px;
        }

        /* BOX */
        .box {
            background: #fff;
            padding: 20px;
            border-radius: 15px;
            margin-top: 30px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #0b5ed7;
            color: #fff;
        }

        /* FORM */
        form {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-top: 30px;
        }

        form h3 {
            margin-top: 0;
            color: #0b5ed7;
            text-align: center;
        }

        .form-group {
            margin-bottom: 15px;
        }

        input,
        select,
        button {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        button {
            background: #0b5ed7;
            color: #fff;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        button:hover {
            background: #084298;
        }

        /* MESSAGE */
        .message {
            padding: 10px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
            color: green;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            margin-top: 30px;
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


    <div class="sidebar">

        <div class="logo">
            <img src="image/somanet_tech.png" alt="Somanet">
            <span>somanet_tech</span>
        </div>

        <h2>Somanet Admin</h2>
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="users.php">👥 Users</a>
        <a href="admin_contact.php" class="active">📩 Contact Messages</a>
        <a href="admin_oders.php">🛒 oders</a>
        <a href="upload_product.php">➕ Add Products</a>
        <!-- <a href="courses.php">📚 Courses</a> -->
        <a href="uproad_corse.php">➕ Upload Courses</a>
        <a href="media.php">🎥 Media</a>
        <a href="logout.php">🚪 Logout</a>
    </div>
    <div class="main">

        <div class="topbar">
            <h1>Welcome,
                <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?> 👋
            </h1>
            <a href="logout.php" class="logout">Logout</a>
        </div>

        <div class="stats">
            <div class="card">
                <h2>
                    <?= $users_count ?>
                </h2>
                <p>Total Users</p>
            </div>
            <div class="card">
                <h2>
                    <?= $products_count ?>
                </h2>
                <p>Total Products</p>
            </div>
            <div class="card">
                <h2>
                    <?= $courses_count ?>
                </h2>
                <p>Total Courses</p>
            </div>
            <div class="card">
                <h2>
                    <?= $media_count ?>
                </h2>
                <p>Media Files</p>
            </div>
        </div>

        <div class="box">
            <h2>📁 Recent Uploads</h2>
            <table>
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Date</th>
                </tr>
                <?php 
        if(!empty($recent) && $recent !== true){
            while($row = $recent->fetch_assoc()){ ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($row['title']) ?>
                    </td>
                    <td>
                        <?= ucfirst($row['type']) ?>
                    </td>
                    <td>
                        <?= date("d M Y", strtotime($row['created_at'])) ?>
                    </td>
                </tr>
                <?php } } else { ?>
                <tr>
                    <td colspan="3">Hakuna uploads za hivi karibuni</td>
                </tr>
                <?php } ?>
            </table>
        </div>


        <div class="footer">
            &copy;
            <?= date("Y") ?> Somanet L.T.D | Admin Panel
        </div>

    </div>
</body>

</html>