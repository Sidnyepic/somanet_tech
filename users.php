<?php
session_start();
if(empty($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost","root","","somanet_tech");
if($conn->connect_error) die("Database Error: ".$conn->connect_error);

$message = "";

// DELETE USER
if(isset($_GET['delete_id'])){
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: users.php");
    exit();
}

// ADD USER
if(isset($_POST['add_user'])){
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $dob = trim($_POST['dob'] ?? '');
    $password = ($_POST['password'] ?? '');
    $role = $_POST['role'] ?? '';

    if($name && $email && $password && $role && $phone && $dob){
        $stmt = $conn->prepare("INSERT INTO users(full_name,email,phone,dob,password,role) VALUES(?,?,?,?,?,?)");
        $stmt->bind_param("ssssss",$name,$email,$phone,$dob,$password,$role);
        if($stmt->execute()){
            $message = "User added successfully!";
        } else {
            $message = "Error: ".$conn->error;
        }
    } else {
        $message = "Please fill all fields!";
    }
}

// GET USERS
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" type="image/png" sizes="48x48" href="image/somanet_tech.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Users</title>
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
            background: #eaffea;
            color: #0a7a0a;
        }

        /* CARD */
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

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #0b5ed7;
            color: #fff;
        }

        tr:hover {
            background: #f1f1f1;
        }

        a.delete {
            color: red;
            text-decoration: none;
            font-weight: bold;
        }

        a.delete:hover {
            text-decoration: underline;
        }

        /* FORM */
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        input,
        select,
        button {
            padding: 12px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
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
            background: #084298;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            margin-top: 40px;
            color: #777;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>Somanet Admin</h2>
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="users.php" class="active">👥 Users</a>
        <a href="admin_contact.php">📩 Contact Messages</a>
        <a href="upload_product.php">➕ Add Products</a>
        <a href="uproad_corse.php">➕ Upload Courses</a>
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
        <div class="message">
            <?= $message ?>
        </div>
        <?php endif; ?>

        <!-- USER LIST -->
        <div class="card">
            <h2>User List</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Date of Birth</th>
                        <th>Role</th>
                        <th>Password</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $users->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?= $row['id'] ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($row['full_name']) ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($row['email']) ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($row['phone'] ?? '') ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($row['dob'] ?? '') ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($row['role']) ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($row['password']) ?>
                        </td>

                        <td>
                            <a href="edit_user.php?id=<?= $row['id'] ?>">Edit</a> |
                            <a href="?delete_id=<?= $row['id'] ?>" class="delete"
                                onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- ADD NEW USER -->
        <div class="card">
            <h2>Add New User</h2>
            <form method="post">
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="phone" placeholder="Phone Number" required>
                <input type="date" name="dob" placeholder="Date of Birth" required>
                <input type="password" name="password" placeholder="Password" required>
                <select name="role" required>
                    <option value="">Select Role</option>
                    <option value="Admin">Admin</option>
                    <option value="User">User</option>
                </select>
                <button type="submit" name="add_user">Add User</button>
            </form>
        </div>

        <div class="footer">
            &copy;
            <?= date("Y") ?> Somanet L.T.D | Admin Panel
        </div>

    </div>
</body>

</html>