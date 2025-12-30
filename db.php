<?php
$conn = new mysqli("localhost", "root", "", "somanet_tech");
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
