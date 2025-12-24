<?php
session_start();
include 'config.php';
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher'){
    header("Location: login.php");
    exit;
}

$quiz_id = $_GET['quiz_id'];
$results = $conn->query("SELECT attempts.*, users.name AS student_name FROM attempts JOIN users ON attempts.student_id=users.id WHERE quiz_id=$quiz_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Performance</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(135deg, #fdfbfb, #ebedee);
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #222;
        }
        a {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #007bff;
            font-weight: 600;
        }
        a:hover {
            text-decoration: underline;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
        }
        th {
            background: #f0f4f8;
            color: #333;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        tr:hover {
            background: #d6e4ff;
            transition: 0.2s;
        }
    </style>
</head>
<body>

<h2>Student Performance</h2>
<a href="teacher_dashboard.php">&larr; Back to Dashboard</a>

<table>
    <tr>
        <th>Student</th>
        <th>Score</th>
        <th>Date</th>
    </tr>
    <?php while($r = $results->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($r['student_name']) ?></td>
        <td><?= $r['score'] ?></td>
        <td><?= $r['attempt_date'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
