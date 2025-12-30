<?php
session_start();

$conn = new mysqli("localhost", "root", "", "somanet_tech");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $country = trim($_POST['country']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm_password']);
    $dob = $_POST['year'] . "-" . $_POST['month'] . "-" . $_POST['day'];

    if ($password !== $confirm) {
        $message = "Passwords do not match!";
        $message_type = "error";
    } else {
        $role = "user";

        $stmt = $conn->prepare(
            "INSERT INTO users (full_name, username, phone, email, country, password, role, dob) VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        if ($stmt) {
            $stmt->bind_param("ssssssss", $full_name, $username, $phone, $email, $country, $password, $role, $dob);
            if ($stmt->execute()) {
                $_SESSION['success_message'] = "Registration successful! You can now log in.";
                header("Location: ".$_SERVER['PHP_SELF']);
                exit;
            } else {
                $message = "Error: Username, Phone or Email may already exist!";
                $message_type = "error";
            }
            $stmt->close();
        } else {
            $message = "Something went wrong!";
            $message_type = "error";
        }
    }
}

$conn->close();

if (isset($_SESSION['success_message'])) {
    $message = $_SESSION['success_message'];
    $message_type = "success";
    unset($_SESSION['success_message']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <link rel="icon" type="image/png" sizes="48x48" href="image/somanet_tech.png">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | Somanet Technologies</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #0b5ed7, #2563eb);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .topbar {
      background: #fff;
      padding: 12px 30px;
      display: flex;
      align-items: center;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
    }

    .topbar img {
      height: 55px;
    }

    .topbar span {
      font-weight: 700;
      font-size: 18px;
      color: #0b5ed7;
      margin-left: 12px;
    }

    .main {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 30px 15px;
    }

    .card {
      background: #fff;
      width: 100%;
      max-width: 500px;
      padding: 35px;
      border-radius: 18px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, .15);
      text-align: center;
    }

    h2 {
      text-align: center;
      margin-bottom: 15px;
      color: #0b5ed7;
    }

    .message {
      margin-bottom: 12px;
      font-weight: 600;
      padding: 10px;
      border-radius: 8px;
    }

    .message.error {
      color: #842029;
      background: #f8d7da;
      border: 1px solid #f5c2c7;
    }

    .message.success {
      color: #0f5132;
      background: #d1e7dd;
      border: 1px solid #badbcc;
    }

    .group {
      margin-top: 15px;
    }

    .box {
      background: #f1f1f1;
      padding: 14px;
      border-radius: 10px;
      display: flex;
      gap: 8px;
      align-items: center;
    }

    input,
    select {
      border: none;
      background: transparent;
      outline: none;
      width: 100%;
      font-size: 15px;
    }

    .eye {
      cursor: pointer;
    }

    button {
      width: 100%;
      margin-top: 25px;
      padding: 14px;
      border: none;
      border-radius: 10px;
      background: #0b5ed7;
      color: #fff;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
    }

    button:hover {
      background: #084298;
    }

    footer {
      background: #0b5ed7;
      color: #fff;
      padding: 18px;
      text-align: center;
      font-size: 14px;
    }

    footer a {
      color: #fff;
      text-decoration: underline;
    }

    .dob {
      display: flex;
      gap: 10px;
    }
  </style>
</head>

<body>
  <div class="topbar">
    <img src="image/somanet_tech.png" alt="Somanet Logo">
    <span>SOMANET TECHNOLOGIES LIMITED</span>
  </div>

  <div class="main">
    <div class="card">
      <h2>Create SOMANET ID</h2>
      <?php if($message!=""){ echo "<div class='message $message_type'>$message</div>"; } ?>

      <form method="POST">
        <div class="group">
          <div class="box"><input type="text" name="full_name" placeholder="Full Name" required></div>
        </div>
        <div class="group">
          <div class="box"><input type="text" name="username" placeholder="Username" required></div>
        </div>
        <div class="group">
          <div class="box"><input name="phone" placeholder="Phone number" required></div>
        </div>
        <div class="group">
          <div class="box"><input type="email" name="email" placeholder="Email address" required></div>
        </div>
        <div class="group">
          <div class="box">
            <select name="country" required>
              <option value="">Select your country</option>
              <option value="Algeria">Algeria</option>
              <option value="Angola">Angola</option>
              <option value="Benin">Benin</option>
              <option value="Botswana">Botswana</option>
              <option value="Burkina Faso">Burkina Faso</option>
              <option value="Burundi">Burundi</option>
              <option value="Cabo Verde">Cabo Verde</option>
              <option value="Cameroon">Cameroon</option>
              <option value="Central African Republic">Central African Republic</option>
              <option value="Chad">Chad</option>
              <option value="Comoros">Comoros</option>
              <option value="Congo (Brazzaville)">Congo (Brazzaville)</option>
              <option value="Congo (Kinshasa)">Congo (Kinshasa)</option>
              <option value="Djibouti">Djibouti</option>
              <option value="Egypt">Egypt</option>
              <option value="Equatorial Guinea">Equatorial Guinea</option>
              <option value="Eritrea">Eritrea</option>
              <option value="Eswatini">Eswatini</option>
              <option value="Ethiopia">Ethiopia</option>
              <option value="Gabon">Gabon</option>
              <option value="Gambia">Gambia</option>
              <option value="Ghana">Ghana</option>
              <option value="Guinea">Guinea</option>
              <option value="Guinea-Bissau">Guinea-Bissau</option>
              <option value="Ivory Coast">Ivory Coast</option>
              <option value="Kenya">Kenya</option>
              <option value="Lesotho">Lesotho</option>
              <option value="Liberia">Liberia</option>
              <option value="Libya">Libya</option>
              <option value="Madagascar">Madagascar</option>
              <option value="Malawi">Malawi</option>
              <option value="Mali">Mali</option>
              <option value="Mauritania">Mauritania</option>
              <option value="Mauritius">Mauritius</option>
              <option value="Morocco">Morocco</option>
              <option value="Mozambique">Mozambique</option>
              <option value="Namibia">Namibia</option>
              <option value="Niger">Niger</option>
              <option value="Nigeria">Nigeria</option>
              <option value="Rwanda">Rwanda</option>
              <option value="Sao Tome & Principe">Sao Tome & Principe</option>
              <option value="Senegal">Senegal</option>
              <option value="Seychelles">Seychelles</option>
              <option value="Sierra Leone">Sierra Leone</option>
              <option value="Somalia">Somalia</option>
              <option value="South Africa">South Africa</option>
              <option value="South Sudan">South Sudan</option>
              <option value="Sudan">Sudan</option>
              <option value="Tanzania">Tanzania</option>
              <option value="Togo">Togo</option>
              <option value="Tunisia">Tunisia</option>
              <option value="Uganda">Uganda</option>
              <option value="Zambia">Zambia</option>
              <option value="Zimbabwe">Zimbabwe</option>
            </select>
          </div>
        </div>

        <div class="group">
          <div class="box"><input type="password" id="p1" name="password" placeholder="Password" required><span
              class="eye" onclick="toggle('p1')">👁</span></div>
        </div>
        <div class="group">
          <div class="box"><input type="password" id="p2" name="confirm_password" placeholder="Confirm password"
              required><span class="eye" onclick="toggle('p2')">👁</span></div>
        </div>

        <div class="group dob">
          <div class="box"><select name="year">
              <?php for($y=2005;$y>=1950;$y--)echo"<option>$y</option>";?>
            </select></div>
          <div class="box"><select name="month">
              <?php for($m=1;$m<=12;$m++)echo"<option>$m</option>";?>
            </select></div>
          <div class="box"><select name="day">
              <?php for($d=1;$d<=31;$d++)echo"<option>$d</option>";?>
            </select></div>
        </div>

        <button>REGISTER</button>
        <a href="login.php" class="login-link">
          log in
        </a>

      </form>
    </div>
  </div>

  <footer>
    ©
    <?php echo date("Y"); ?> SOMANET TECHNOLOGIES LIMITED · Dar es Salaam, Tanzania <br>
    Email: info@somanettech.co.tz | Phone: +255 758 345 205 <br>
    Website: <a href="https://somanettech.co.tz" target="_blank">somanettech.co.tz</a>
  </footer>

  <script>
    function toggle(id) {
      let x = document.getElementById(id);
      x.type = (x.type === "password") ? "text" : "password";
    }
  </script>
</body>

</html>