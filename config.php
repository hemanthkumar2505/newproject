<?php
$host = "localhost";
$dbname = "online_quiz";
$user = "root";
$pass = ""; // XAMPP default is empty
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
