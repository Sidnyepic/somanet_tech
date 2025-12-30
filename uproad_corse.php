<?php
session_start();
if(empty($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost","root","","somanet_tech");
if($conn->connect_error) die("Database Error: ".$conn->connect_error);

$message = "";
$message_color = "green";

// DELETE COURSE
if(isset($_GET['delete_id'])){
    $id = intval($_GET['delete_id']);
    // delete image file first
    $res = $conn->query("SELECT image FROM courses WHERE id=$id");
    if($res && $res->num_rows){
        $row = $res->fetch_assoc();
        if(!empty($row['image']) && file_exists("uploads/".$row['image'])){
            unlink("uploads/".$row['image']);
        }
    }
    $conn->query("DELETE FROM courses WHERE id=$id");
    $message = "Course deleted successfully!";
    $message_color = "green";
}

// UPLOAD COURSE
if($_SERVER['REQUEST_METHOD']=="POST"){
    $title = trim($_POST['title']);
    $meta = trim($_POST['meta']);
    $badge = trim($_POST['badge']);
    $instructor = trim($_POST['instructor']);
    $current_price = trim($_POST['current_price']);
    $original_price = trim($_POST['original_price']);
    $duration = trim($_POST['duration']);

    if(isset($_FILES['image']) && $_FILES['image']['error']==0){
        $img_name = time().'_'.basename($_FILES['image']['name']);
        $img_tmp = $_FILES['image']['tmp_name'];
        $allowed_types = ['image/jpeg','image/png','image/gif'];

        if(!in_array($_FILES['image']['type'],$allowed_types)){
            $message = "Please select a valid image (JPEG, PNG, GIF).";
            $message_color = "red";
        } else {
            if(!is_dir("uploads")) mkdir("uploads");
            move_uploaded_file($img_tmp,"uploads/".$img_name);

            $stmt = $conn->prepare("INSERT INTO courses(title, meta, badge, instructor, current_price, original_price, image, duration, views) VALUES(?,?,?,?,?,?,?,?,0)");
            $stmt->bind_param("ssssssss",$title,$meta,$badge,$instructor,$current_price,$original_price,$img_name,$duration);

            if($stmt->execute()){
                $message = "✔ Course uploaded successfully!";
                $message_color = "green";
            } else {
                $message = "Error: ".$stmt->error;
                $message_color = "red";
            }
        }
    } else {
        $message = "Please select an image for the course.";
        $message_color = "red";
    }
}

// GET COURSES
$courses = $conn->query("SELECT * FROM courses ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <link rel="icon" type="image/png" sizes="48x48" href="image/somanet_tech.png">
  <meta charset="UTF-8">
  <title>Upload & Manage Courses | Somanet Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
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
      font-weight: bold;
    }

    .logout:hover {
      opacity: .85;
    }

    /* MESSAGE */
    .message {
      padding: 12px;
      margin-bottom: 20px;
      border-radius: 6px;
      font-weight: bold;
      text-align: center;
    }

    .message.green {
      background: #eaffea;
      color: #0a7a0a;
    }

    .message.red {
      background: #ffeaea;
      color: #a00;
    }

    /* CARD FORM */
    .card {
      background: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, .1);
      margin-bottom: 30px;
    }

    .card h2 {
      text-align: center;
      color: #1e90ff;
      margin-bottom: 25px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    input[type=text],
    textarea,
    input[type=file] {
      padding: 12px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 14px;
    }

    textarea {
      resize: none;
      height: 100px;
    }

    button {
      background: #0b5ed7;
      color: #fff;
      padding: 12px;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      transition: .3s;
    }

    button:hover {
      background: #084298;
    }

    /* COURSE CARDS */
    .all-courses {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 25px;
      padding: 20px;
    }

    .course-card {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, .1);
    }

    .course-img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-radius: 8px;
      margin-bottom: 15px;
    }

    .course-title {
      font-size: 20px;
      color: #0b3c5d;
      margin-bottom: 8px;
    }

    .course-badge {
      background: #1e90ff;
      color: #fff;
      padding: 4px 10px;
      border-radius: 4px;
      font-size: 12px;
      margin-right: 5px;
    }

    .course-instructor,
    .course-price,
    .course-duration {
      font-size: 14px;
      margin: 4px 0;
    }

    .old-price {
      text-decoration: line-through;
      color: #777;
      margin-left: 8px;
    }

    .course-meta {
      font-size: 14px;
      color: #333;
      margin: 10px 0;
      line-height: 1.5;
    }

    .delete {
      display: inline-block;
      margin-top: 10px;
      color: red;
      text-decoration: none;
      font-weight: bold;
    }

    .delete:hover {
      text-decoration: underline;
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
      body {
        flex-direction: column;
      }

      .sidebar {
        width: 100%;
        min-height: auto;
      }

      .main {
        padding: 15px;
      }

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

    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="users.php">👥 Users</a>
    <a href="admin_contact.php">📩 Contact Messages</a>
    <a href="upload_product.php">➕ Add Products</a>
    <a href="uproad_corse.php" class="active">➕ Upload Courses</a>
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

    <?php if($message!=""): ?>
    <div class="message <?= $message_color ?>">
      <?= $message ?>
    </div>
    <?php endif; ?>

    <div class="card">
      <h2>Upload New Course</h2>
      <form action="" method="post" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Course Title" required>
        <textarea name="meta" placeholder="Course Description" required></textarea>
        <input type="text" name="badge" placeholder="Badge (e.g., New, Popular)">
        <input type="text" name="instructor" placeholder="Instructor Name" required>
        <input type="text" name="current_price" placeholder="Current Price" required>
        <input type="text" name="original_price" placeholder="Original Price">
        <input type="text" name="duration" placeholder="Duration (e.g., 3 weeks, 10 hours)" required>
        <input type="file" name="image" accept="image/*" required>
        <button type="submit">Upload Course</button>
      </form>
    </div>

    <div class="card">
      <h2>All Courses</h2>
      <div class="all-courses">
        <?php while($c = $courses->fetch_assoc()): ?>
        <div class="course-card">
          <?php if(!empty($c['image'])): ?>
          <img src="uploads/<?= $c['image'] ?>" alt="<?= htmlspecialchars($c['title']) ?>" class="course-img">
          <?php endif; ?>
          <div class="course-info">
            <h2 class="course-title">
              <?= htmlspecialchars($c['title']) ?>
            </h2>
            <?php if(!empty($c['badge'])): ?>
            <span class="course-badge">
              <?= htmlspecialchars($c['badge']) ?>
            </span>
            <?php endif; ?>
            <p class="course-instructor"><b>Instructor:</b>
              <?= htmlspecialchars($c['instructor']) ?>
            </p>
            <p class="course-price"><b>Price:</b> TZS
              <?= number_format($c['current_price']) ?>
              <?php if($c['original_price']): ?>
              <span class="old-price">TZS
                <?= number_format($c['original_price']) ?>
              </span>
              <?php endif; ?>
            </p>
            <div class="course-meta">
              <?= nl2br(htmlspecialchars($c['meta'])) ?>
            </div>
            <p class="course-duration"><b>Duration:</b>
              <?= htmlspecialchars($c['duration']) ?>
            </p>
            <a href="?delete_id=<?= $c['id'] ?>" class="delete"
              onclick="return confirm('Are you sure you want to delete this course?')">Delete</a>
          </div>
        </div>
        <?php endwhile; ?>
      </div>
    </div>

    <div class="footer">
      &copy;
      <?= date("Y") ?> Somanet L.T.D | Admin Panel
    </div>

  </div>
</body>

</html>