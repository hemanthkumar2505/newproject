<?php
session_start();
include 'config.php';
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'student'){
    header("Location: login.php");
    exit;
}

$attempt_id = $_GET['attempt_id'];
$attempt = $conn->query("SELECT * FROM attempts WHERE id=$attempt_id")->fetch_assoc();
$quiz_id = $attempt['quiz_id'];
$questions = $conn->query("SELECT * FROM questions WHERE quiz_id=$quiz_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quiz Result</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg,#FFDEE9,#B5FFFC);
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: rgba(255,255,255,0.95);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        h2, h3 {
            text-align: center;
            color: #333;
        }
        .score {
            font-size: 24px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 25px;
        }
        .question-card {
            background: #f8f8f8;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            border-left: 6px solid #007bff;
        }
        .question-card p {
            margin: 5px 0;
        }
        .correct {
            color: green;
            font-weight: 600;
        }
        .incorrect {
            color: red;
            font-weight: 600;
        }
        .explanation {
            font-style: italic;
            color: #555;
            margin-top: 5px;
        }
        a {
            display: block;
            width: max-content;
            margin: 20px auto 0;
            padding: 10px 20px;
            background: linear-gradient(45deg,#ff758c,#ff7eb3);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            text-align: center;
            font-weight: 600;
            transition: 0.3s;
        }
        a:hover {
            box-shadow: 0 0 12px #ff7eb3;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Quiz Result</h2>
    <div class="score">Score: <?= $attempt['score'] ?></div>
    <a href="student_dashboard.php">Back to Dashboard</a>

    <h3>Details:</h3>
    <?php while($q = $questions->fetch_assoc()): ?>
        <div class="question-card">
            <p><b><?= $q['question_text'] ?></b></p>
            <?php
            $student_answer = $conn->query("SELECT * FROM student_answers WHERE attempt_id=$attempt_id AND question_id=".$q['id'])->fetch_assoc();
            $selected_option = $conn->query("SELECT * FROM options WHERE id=".$student_answer['selected_option'])->fetch_assoc();
            $options = $conn->query("SELECT * FROM options WHERE question_id=".$q['id']);
            while($opt = $options->fetch_assoc()):
                $class = '';
                if ($opt['is_correct']) $class = 'correct';
                elseif ($opt['id'] == $selected_option['id']) $class = 'incorrect';
            ?>
                <p class="<?= $class ?>"><?= $opt['option_text'] ?></p>
            <?php endwhile; ?>
            <?php if($q['explanation']): ?>
                <p class="explanation">Explanation: <?= $q['explanation'] ?></p>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
</div>
</body>
</html>
