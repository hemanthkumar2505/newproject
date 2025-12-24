<?php
session_start();
include 'config.php';
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher'){
    header("Location: login.php");
    exit;
}
$teacher_id = $_SESSION['user_id'];

// Fetch teacher's quizzes
$result = $conn->query("SELECT * FROM quizzes WHERE teacher_id=$teacher_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Teacher Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #222;
            margin-bottom: 20px;
        }
        .top-links {
            text-align: center;
            margin-bottom: 25px;
        }
        .top-links a {
            color: #007bff;
            text-decoration: none;
            margin: 0 10px;
            font-weight: 600;
        }
        .top-links a:hover {
            text-decoration: underline;
        }
        .form-card, .quiz-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            transition: 0.3s;
        }
        .form-card:hover, .quiz-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }
        form input[type="text"], form textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            padding: 12px 20px;
            background: linear-gradient(45deg, #ff758c, #ff7eb3);
            border: none;
            color: white;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: linear-gradient(45deg, #ff7eb3, #ff758c);
            box-shadow: 0 4px 15px rgba(255,126,179,0.5);
        }
        .quiz-card a {
            margin-right: 10px;
            color: #007bff;
            text-decoration: none;
            font-weight: 600;
        }
        .quiz-card a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h2>Welcome, <?= $_SESSION['name'] ?> (Teacher)</h2>

<div class="top-links">
    <a href="logout.php">Logout</a> | 
    <a href="change_password.php">Change Password</a>
</div>

<div class="form-card">
    <h3>Create New Quiz</h3>
    <form method="post" action="create_quiz.php">
        <input type="text" name="title" placeholder="Quiz Title" required>
        <textarea name="description" placeholder="Quiz Description"></textarea>
        <button type="submit">Create Quiz</button>
    </form>
</div>

<h3>Your Quizzes</h3>
<?php while($row = $result->fetch_assoc()): ?>
    <div class="quiz-card">
        <strong><?= htmlspecialchars($row['title']) ?></strong>
        <div>
            <a href="manage_quiz.php?id=<?= $row['id'] ?>">Manage</a>
            <a href="view_results.php?quiz_id=<?= $row['id'] ?>">View Results</a>
        </div>
    </div>
<?php endwhile; ?>

</body>
</html>
