<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include 'db.php'; // Unganisha database

$user_id = $_SESSION['user_id'];

// Pata taarifa za user kutoka database
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){
    $user = $result->fetch_assoc();
} else {
    echo "Taarifa za user hazipatikani!";
    exit();
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile | Somanet L.T.D</title>
<style>
  body{
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background:#f0f2f5;
    margin:0;
  }
  .profile-container{
    max-width:800px;
    margin:100px auto;
    background:#fff;
    padding:40px;
    border-radius:20px;
    box-shadow:0 12px 30px rgba(0,0,0,0.2);
    text-align:center;
  }
  h2{color:#0b5ed7;}
  p{font-size:1.1em; color:#333;}
  a.logout-btn{
    display:inline-block;
    margin-top:20px;
    padding:12px 25px;
    background:#dc3545;
    color:#fff;
    border-radius:10px;
    text-decoration:none;
    transition:0.3s;
  }
  a.logout-btn:hover{background:#b02a37;}
</style>
</head>
<body>

<div class="profile-container">
  <h2>Karibu, <?php echo htmlspecialchars($user['full_name']); ?></h2>
  <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
  <!-- <p><strong>Role:</strong> <?php echo htmlspecialchars($user['role']); ?></p> -->
  <p>Hapa unaweza kuona profile yako na kuendelea kutumia mfumo wa Somanet L.T.D</p>
  <a href="logout.php" class="logout-btn">Logout</a>
</div>

</body>
</html>
