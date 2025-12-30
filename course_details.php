<?php
session_start();
$conn = new mysqli("localhost","root","","somanet_tech");
if($conn->connect_error) die("Database connection failed: ".$conn->connect_error);

if(!isset($_GET['id'])) die("Course not found");
$id = intval($_GET['id']);

// Update views
$conn->query("UPDATE courses SET views = views + 1 WHERE id = $id");

// Fetch course details
$stmt = $conn->prepare("SELECT * FROM courses WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$result = $stmt->get_result();
$course = $result->fetch_assoc();
if(!$course) die("Course not found");

// Fetch other courses
$other_courses = $conn->query("SELECT * FROM courses WHERE id != $id ORDER BY created_at DESC");

// Sample comments
$comments = [
    ["name"=>"Nana M.","image"=>"https://randomuser.me/api/portraits/women/44.jpg","stars"=>4,"message"=>"This course gave me confidence to learn programming.","likes"=>25,"views"=>100],
    ["name"=>"Sidney L.","image"=>"https://randomuser.me/api/portraits/men/22.jpg","stars"=>5,"message"=>"Easy to understand and detailed explanations.","likes"=>30,"views"=>120]
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= htmlspecialchars($course['title']); ?>
    </title>
    <link rel="icon" type="image/png" sizes="48x48" href="image/somanet_tech.png">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }

        .top-nav {
            background: #fff;
            border-bottom: 1px solid #ddd;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            max-width: 1300px;
            margin: auto;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: bold;
            color: #111;
        }

        .logo img {
            height: 36px;
        }

        .nav-links {
            display: flex;
            gap: 25px;
        }

        .nav-links a {
            text-decoration: none;
            color: #111;
            font-weight: 500;
        }

        .nav-links a:hover {
            color: #d32f2f;
        }

        .search-box {
            display: flex;
            align-items: center;
            border: 1px solid #ccc;
            border-radius: 20px;
            padding: 4px 10px;
        }

        .search-box input {
            border: none;
            outline: none;
            width: 140px;
        }

        .search-box button {
            border: none;
            background: none;
            cursor: pointer;
        }

        .container {
            max-width: 700px;
            margin: 20px auto;
            padding: 15px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
        }

        .course-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
        }

        .course-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .course-header h1 {
            font-size: 22px;
            color: #111;
        }

        .badge {
            background: #f59e0b;
            color: #111;
            padding: 4px 8px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 12px;
        }

        .course-meta p {
            margin: 10px 0;
            line-height: 1.5;
            color: #555;
        }

        .course-meta ul {
            margin: 10px 0;
            padding-left: 20px;
        }

        .course-meta li {
            margin: 4px 0;
        }

        .course-details p {
            margin: 5px 0;
            font-weight: bold;
            color: #374151;
        }

        .course-price {
            color: #16a34a;
            font-weight: bold;
        }

        .course-original {
            text-decoration: line-through;
            color: #888;
            margin-left: 5px;
        }

        .btn-enroll {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 20px;
            background: #4A90E2;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: .3s;
        }

        .btn-enroll:hover {
            background: #357ABD;
        }

        .other-courses {
            margin-top: 25px;
        }

        .other-courses h3 {
            text-align: center;
            color: #1e88e5;
            margin-bottom: 15px;
        }

        .other-courses-scroll {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding: 5px;
            scroll-behavior: smooth;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .other-courses-scroll::-webkit-scrollbar {
            display: none;
        }

        .other-card {
            min-width: 140px;
            background: #fff;
            border: 1px solid #ccc;
            border-radius: 8px;
            overflow: hidden;
            flex-shrink: 0;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: .3s;
        }

        .other-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .other-card img {
            width: 100%;
            height: 90px;
            object-fit: cover;
        }

        .other-card .title {
            text-align: center;
            padding: 6px;
            font-weight: bold;
            font-size: 12px;
        }

        .comment-input-section {
            border: 2px solid #000;
            background: #f0f2f5;
            padding: 15px;
            margin-top: 15px;
        }

        .comment-input-section h3 {
            text-align: center;
            color: #4A90E2;
            margin-bottom: 15px;
        }

        .inline-comment-box {
            display: flex;
            gap: 8px;
            max-width: 600px;
            margin: auto 0 20px auto;
        }

        .inline-comment-box input {
            flex: 1;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 13px;
        }

        .inline-comment-box button {
            padding: 10px 20px;
            background: #4A90E2;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .inline-comment-box button:hover {
            background: #357ABD;
        }

        .comments-table {
            width: 100%;
            border-collapse: collapse;
        }

        .comment-row {
            display: flex;
            align-items: flex-start;
            padding: 12px;
            margin-bottom: 8px;
            background: #fff;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.05);
            border-radius: 6px;
        }

        .profile-pic img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 12px;
        }

        .comment-content h5 {
            margin-bottom: 3px;
            font-weight: bold;
            color: #333;
            font-size: 14px;
        }

        .comment-content p {
            font-size: 13px;
            color: #555;
            margin-bottom: 6px;
        }

        .comment-content .comment-stats {
            display: flex;
            gap: 10px;
            font-size: 12px;
            color: #888;
        }

        .comment-content .comment-stats span {
            display: flex;
            align-items: center;
            gap: 4px;
        }
    </style>
</head>

<body>

    <header class="top-nav">
        <div class="nav-container">
            <div class="logo"><img src="image/somanet_tech.png" alt="Somanet Tech"><span>Somanet Tech</span></div>
            <nav class="nav-links">
                <a href="index.php">Home</a>
                <a href="corse.php">Courses</a>
                <a href="display_pro.php">Products</a>
                <a href="about_us.php">About</a>
                <a href="contact_us.php">Contact</a>
                <a href="login.php"><b>Login</b></a>
            </nav>
            <div class="search-box"><input type="text" placeholder="Search / Filter"><button>🔍</button></div>
        </div>
    </header>

    <div class="container">
        <?php if(!empty($course['image'])): ?>
        <img src="uploads/<?= htmlspecialchars($course['image']); ?>" class="course-img"
            alt="<?= htmlspecialchars($course['title']); ?>">
        <?php else: ?>
        <img src="https://via.placeholder.com/700x200?text=No+Image" class="course-img" alt="No Image">
        <?php endif; ?>

        <div class="course-header">
            <h1>
                <?= htmlspecialchars($course['title']); ?>
            </h1>
            <?php if(!empty($course['badge'])): ?>
            <div class="badge">
                <?= htmlspecialchars($course['badge']); ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="course-meta">
            <?php
// Convert meta text to paragraphs or list items
$lines = explode("\n", $course['meta']);
$openList = false;
foreach($lines as $line){
    $line = trim($line);
    if(empty($line)) continue;
    if(preg_match('/^(\*|\-)\s+(.*)$/', $line, $matches)){
        if(!$openList){ echo "<ul>"; $openList=true; }
        echo "<li>".htmlspecialchars($matches[2])."</li>";
    } else {
        if($openList){ echo "</ul>"; $openList=false; }
        echo "<p>".htmlspecialchars($line)."</p>";
    }
}
if($openList) echo "</ul>";
?>
        </div>

        <div class="course-details">
            <p class="course-duration"><b>Duration:</b>
                <?= htmlspecialchars($course['duration']); ?>
            </p>
            <p class="course-instructor"><b>Instructor:</b>
                <?= htmlspecialchars($course['instructor']); ?>
            </p>
            <p class="course-price"><b>Price:</b>
                <?= htmlspecialchars($course['current_price']); ?>
                <?php if(!empty($course['original_price'])): ?><span class="course-original">
                    <?= htmlspecialchars($course['original_price']); ?>
                </span>
                <?php endif; ?>
            </p>
        </div>

        <?php if(isset($_SESSION['user_id'])): ?>
        <a href="course_content.php?id=<?= $course['id']; ?>" class="btn-enroll">Join Course</a>
        <?php else: ?>
        <a href="login.php?redirect=course_content.php&id=<?= $course['id']; ?>" class="btn-enroll">Join Course</a>
        <?php endif; ?>
    </div>

    <section class="other-courses">
        <h3>Other Courses You Might Like</h3>
        <div class="other-courses-scroll">
            <?php while($oc = $other_courses->fetch_assoc()): ?>
            <a href="course_details.php?id=<?= $oc['id']; ?>" class="other-card">
                <?php if($oc['image']): ?><img src="uploads/<?= $oc['image'] ?>"
                    alt="<?= htmlspecialchars($oc['title']) ?>">
                <?php endif; ?>
                <div class="title">
                    <?= htmlspecialchars($oc['title']) ?>
                </div>
            </a>
            <?php endwhile; ?>
        </div>
    </section>

    <section class="comment-input-section">
        <h3>Write Your Comment</h3>
        <div class="inline-comment-box">
            <input type="text" placeholder="Write your comment here...">
            <button>Send</button>
        </div>

        <table class="comments-table">
            <tbody>
                <?php foreach($comments as $c): ?>
                <tr class="comment-row">
                    <td class="profile-pic"><img src="<?= htmlspecialchars($c['image']); ?>" alt="Profile"></td>
                    <td class="comment-content">
                        <h5>
                            <?= htmlspecialchars($c['name']); ?>
                        </h5>
                        <div class="comment-stars">
                            <?php for($i=1;$i<=5;$i++){echo ($i<=$c['stars'])?"⭐":"☆";} ?>
                        </div>
                        <p>
                            <?= htmlspecialchars($c['message']); ?>
                        </p>
                        <div class="comment-stats"><span>❤️
                                <?= htmlspecialchars($c['likes']); ?>
                            </span><span>👁
                                <?= htmlspecialchars($c['views']); ?>
                            </span></div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

</body>

</html>