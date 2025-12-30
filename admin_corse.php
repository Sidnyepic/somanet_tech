<?php
/* ================= SESSION & SECURITY ================= */
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

/* ================= DATABASE CONNECTION ================= */
$conn = new mysqli("localhost","root","","somanet_tech");
if($conn->connect_error){
    die("Database connection failed");
}

/* ================= DASHBOARD COUNTS ================= */
$users_count    = $conn->query("SELECT id FROM users")->num_rows;
$products_count = $conn->query("SELECT id FROM products")->num_rows;
$courses_count  = $conn->query("SELECT id FROM courses")->num_rows;
$media_count    = $conn->query("SELECT id FROM media")->num_rows;

/* ================= RECENT UPLOADS ================= */
$recent = $conn->query("SELECT title,type,created_at FROM media ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" sizes="48x48" href="image/somanet_tech.png">
<meta charset="UTF-8">
<title>Admin Dashboard | Somanet</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Segoe UI, Arial, sans-serif;
}
body{
    background:#f4f6f8;
    display:flex;
}

/* ===== SIDEBAR ===== */
.sidebar{
    width:250px;
    background:#0b3c5d;
    min-height:100vh;
    padding:25px 15px;
    color:#fff;
}
.sidebar h2{
    text-align:center;
    margin-bottom:30px;
}
.sidebar a{
    display:block;
    padding:12px 15px;
    margin-bottom:10px;
    color:#fff;
    text-decoration:none;
    border-radius:6px;
    transition:0.3s;
}
.sidebar a:hover{
    background:#1e90ff;
}

/* ===== MAIN AREA ===== */
.main{
    flex:1;
    padding:25px;
}

/* ===== TOP BAR ===== */
.topbar{
    background:#fff;
    padding:15px 20px;
    border-radius:12px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    margin-bottom:25px;
}
.topbar h1{
    font-size:22px;
}
.logout{
    background:#ff4757;
    color:#fff;
    padding:8px 15px;
    border-radius:6px;
    text-decoration:none;
}

/* ===== STATS ===== */
.stats{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
}
.card{
    background:#fff;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    text-align:center;
    transition:0.3s;
}
.card:hover{
    transform:translateY(-5px);
}
.card h2{
    font-size:36px;
    color:#1e90ff;
}
.card p{
    margin-top:10px;
    color:#555;
    font-size:18px;
}

/* ===== TABLE ===== */
.box{
    background:#fff;
    padding:20px;
    border-radius:15px;
    margin-top:30px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}
table{
    width:100%;
    border-collapse:collapse;
}
table th, table td{
    padding:12px;
    border-bottom:1px solid #eee;
    text-align:left;
}
table th{
    background:#f4f6f8;
}

/* ===== FOOTER ===== */
.footer{
    margin-top:30px;
    text-align:center;
    color:#777;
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


<div class="sidebar">
   <div class="logo">
      <img src="image/somanet_tech.png" alt="Somanet">
      <span>somanet_tech</span>
    </div>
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
<!-- ===== MAIN ===== -->
<div class="main">

    <div class="topbar">
        <h1>Welcome, Admin 👋</h1>
        <a href="logout.php" class="logout">Logout</a>
    </div>

    <!-- ===== STATS ===== -->
    <div class="stats">
        <div class="card">
            <h2><?php echo $users_count; ?></h2>
            <p>Total Users</p>
        </div>
        <div class="card">
            <h2><?php echo $products_count; ?></h2>
            <p>Total Products</p>
        </div>
        <div class="card">
            <h2><?php echo $courses_count; ?></h2>
            <p>Total Courses</p>
        </div>
        <div class="card">
            <h2><?php echo $media_count; ?></h2>
            <p>Media Files</p>
        </div>
    </div>

    <!-- ===== CHART ===== -->
    <div class="box">
        <h2>📊 System Overview</h2>
        <canvas id="chart" height="120"></canvas>
    </div>

    <!-- ===== RECENT UPLOADS ===== -->
    <div class="box">
        <h2>📁 Recent Uploads</h2>
        <table>
            <tr>
                <th>Title</th>
                <th>Type</th>
                <th>Date</th>
            </tr>
            <?php while($row = $recent->fetch_assoc()){ ?>
            <tr>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo ucfirst($row['type']); ?></td>
                <td><?php echo date("d M Y", strtotime($row['created_at'])); ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <div class="footer">
        &copy; <?php echo date("Y"); ?> Somanet L.T.D | Admin Panel
    </div>

</div>

<!-- ===== CHART SCRIPT ===== -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('chart'),{
    type:'bar',
    data:{
        labels:['Users','Products','Courses','Media'],
        datasets:[{
            data:[
                <?php echo $users_count; ?>,
                <?php echo $products_count; ?>,
                <?php echo $courses_count; ?>,
                <?php echo $media_count; ?>
            ],
            backgroundColor:['#1e90ff','#2ed573','#ffa502','#ff4757']
        }]
    }
});
</script>
<footer>
<?php
$company = "Somanet Technologies Limited";
$year = date("Y"); // Inatoa mwaka wa sasa automatically
$city = "Dar es Salaam, Tanzania";
$email = "info@somanettech.co.tz";
?>
© <?=$year?> <b><?=$company?></b><br>
<?=$city?> | <a href="mailto:<?=$email?>"><?=$email?></a>
</footer>



</body>
</html>
