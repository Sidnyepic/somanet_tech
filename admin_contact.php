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

// Delete message
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM contact_messages WHERE id=$id");
    header("Location: admin_contact.php");
    exit();
}

// Fetch messages
$messages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <link rel="icon" type="image/png" sizes="48x48" href="image/somanet_tech.png">
  <meta charset="UTF-8">
  <title>Admin | Contact Messages</title>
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

    .sidebar a:hover,
    .sidebar a.active {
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

    /* CARD/BOX */
    .card {
      background: #fff;
      padding: 20px;
      border-radius: 15px;
      margin-bottom: 25px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, .1);
    }

    /* TABLE */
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

    tr:hover {
      background: #f1f1f1;
    }

    /* BUTTON */
    .delete {
      background: #dc3545;
      color: #fff;
      padding: 6px 10px;
      text-decoration: none;
      border-radius: 4px;
      font-size: 14px;
    }

    .delete:hover {
      background: #b02a37;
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
    <!-- <a href="display_pro.php">🛒 Products</a> -->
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

    <div class="card">
      <h2>📩 Contact Messages</h2>
      <table>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Message</th>
          <th>Date</th>
          <th>Action</th>
        </tr>
        <?php if($messages->num_rows > 0): ?>
        <?php while($row = $messages->fetch_assoc()): ?>
        <tr>
          <td>
            <?= $row['id'] ?>
          </td>
          <td>
            <?= htmlspecialchars($row['name']) ?>
          </td>
          <td>
            <?= htmlspecialchars($row['email']) ?>
          </td>
          <td>
            <?= htmlspecialchars($row['phone']) ?>
          </td>
          <td>
            <?= nl2br(htmlspecialchars($row['message'])) ?>
          </td>
          <td>
            <?= date("d M Y", strtotime($row['created_at'])) ?>
          </td>
          <td>
            <a class="delete" onclick="return confirm('Delete this message?')"
              href="?delete=<?= $row['id'] ?>">Delete</a>
          </td>
        </tr>
        <?php endwhile; ?>
        <?php else: ?>
        <tr>
          <td colspan="7" style="text-align:center;">No messages found</td>
        </tr>
        <?php endif; ?>
      </table>
    </div>

    <div class="footer">
      &copy;
      <?= date("Y") ?> Somanet L.T.D | Admin Panel
    </div>

  </div>
</body>

</html>