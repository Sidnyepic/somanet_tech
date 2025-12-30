


<?php
session_start();

/* ===== DATABASE CONNECTION ===== */
$conn = new mysqli("localhost","root","","somanet_tech");
if($conn->connect_error){
    die("Connection failed: ".$conn->connect_error);
}

$message = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    /* ===== GET USER ===== */
    $stmt = $conn->prepare("SELECT id, full_name, password, role FROM users WHERE email=?");
    if(!$stmt){
        die("Prepare failed: ".$conn->error);
    }

    $stmt->bind_param("s",$email);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows === 1){
        $stmt->bind_result($id,$name,$db_password,$role);
        $stmt->fetch();

        /* ===== PLAIN TEXT PASSWORD CHECK ===== */
        if($password === $db_password){

            if($role === 'admin'){
                $_SESSION['admin_id']   = $id;
                $_SESSION['admin_name'] = $name;
                header("Location: dashboard.php");
                exit();
            }else{
                $_SESSION['user_id']   = $id;
                $_SESSION['user_name'] = $name;
                header("Location: index.php");
                exit();
            }

        }else{
            $message = "Incorrect password!";
        }

    }else{
        $message = "Email not found!";
    }

    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="icon" type="image/png" sizes="48x48" href="image/somanet_tech.png">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | Somanet L.T.D</title>

<style>
body{
  margin:0;
  font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
  background:linear-gradient(135deg,#2563eb,#0b5ed7);
  min-height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
}
.login-container{
  background:#fff;
  width:100%;
  max-width:420px;
  padding:40px 35px;
  border-radius:22px;
  box-shadow:0 20px 45px rgba(0,0,0,0.25);
  text-align:center;
}
.logo{
  display:flex;
  justify-content:center;
  margin-bottom:15px;
}
.logo img{
  height:120px;
  border-radius:10px;
  transition:0.3s;
}
.logo img:hover{
  transform:scale(1.05);
}
h2{
  margin-bottom:25px;
  color:#0b5ed7;
  font-size:26px;
}
.message{
  margin-bottom:15px;
  color:red;
  font-weight:600;
}
label{
  display:block;
  text-align:left;
  margin-top:14px;
  font-weight:600;
  font-size:14px;
  color:#333;
}
input{
  width:100%;
  padding:12px 14px;
  margin-top:6px;
  border-radius:10px;
  border:1px solid #d1d5db;
  font-size:15px;
}
input:focus{
  outline:none;
  border-color:#0b5ed7;
  box-shadow:0 0 0 2px rgba(11,94,215,0.2);
}
button{
  width:100%;
  margin-top:25px;
  padding:13px;
  background:#0b5ed7;
  color:#fff;
  border:none;
  border-radius:14px;
  font-size:16px;
  font-weight:600;
  cursor:pointer;
  transition:0.3s;
}
button:hover{
  background:#084298;
}
.register-link{
  display:block;
  margin-top:18px;
  color:#0b5ed7;
  text-decoration:none;
  font-weight:500;
}
.register-link:hover{
  text-decoration:underline;
}
footer{background:#0b5ed7;color:#fff;padding:18px;text-align:center;font-size:14px;}
footer a{color:#fff;text-decoration:underline;}
.dob{display:flex;gap:10px;}
</style>
</head>

<body>

<div class="login-container">

  <div class="logo">
    <img src="image/somanet_tech.png" alt="Somanet Logo">
  </div>

  <h2>Login</h2>

  <?php if($message!=""): ?>
    <div class="message"><?php echo $message; ?></div>
  <?php endif; ?>

  <form method="POST">
    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit">Login</button>
  </form>

  <a href="register.php" class="register-link">Sign up</a>
  <a href="register.php" class="register-link">Forgot password?</a>

</div>



</body>
</html>
