<?php
session_start();
include 'config.php';
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher'){
    header("Location: login.php");
    exit;
}

$quiz_id = $_GET['id'];
$quiz = $conn->query("SELECT * FROM quizzes WHERE id=$quiz_id")->fetch_assoc();
$quiz_code = $quiz['access_code'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_code']) || isset($_POST['generate_code'])) {
        if (isset($_POST['generate_code'])) {
            $new_code = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, 6);
        } else {
            $new_code = !empty($_POST['access_code']) ? $_POST['access_code'] : NULL;
        }
        $stmt = $conn->prepare("UPDATE quizzes SET access_code=? WHERE id=?");
        $stmt->bind_param("si", $new_code, $quiz_id);
        $stmt->execute();
        header("Location: manage_quiz.php?id=$quiz_id");
        exit;
    }

    if (isset($_POST['question_text'])) {
        $question_text = $_POST['question_text'];
        $explanation = $_POST['explanation'];
        $stmt = $conn->prepare("INSERT INTO questions (quiz_id, question_text, explanation) VALUES (?,?,?)");
        $stmt->bind_param("iss", $quiz_id, $question_text, $explanation);
        $stmt->execute();
        $question_id = $stmt->insert_id;

        foreach ($_POST['options'] as $key => $option_text) {
            $is_correct = ($key == ($_POST['correct'] - 1)) ? 1 : 0;
            $stmt2 = $conn->prepare("INSERT INTO options (question_id, option_text, is_correct) VALUES (?,?,?)");
            $stmt2->bind_param("ssi", $question_id, $option_text, $is_correct);
            $stmt2->execute();
        }
    }
}

$questions = $conn->query("SELECT * FROM questions WHERE quiz_id=$quiz_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Quiz</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #74ebd5 0%, #ACB6E5 100%);
            padding: 20px;
        }
        .container { max-width: 900px; margin: auto; background: rgba(255,255,255,0.95); padding: 30px; border-radius: 12px; box-shadow: 0 8px 25px rgba(0,0,0,0.2);}
        h2, h3 { color: #333; text-align: center; margin-bottom: 20px; }
        a { color: #1e90ff; text-decoration: none; }
        a:hover { text-decoration: underline; }
        input[type=text], input[type=number] { width: 100%; padding: 10px; margin: 5px 0 15px; border-radius: 6px; border: 1px solid #ccc; }
        button { padding: 10px 20px; border: none; border-radius: 6px; background: linear-gradient(45deg,#1dd1a1,#10ac84); color: #fff; cursor: pointer; transition: 0.3s; margin-right: 5px; }
        button:hover { box-shadow: 0 0 12px #10ac84; }
        .access-code { text-align: center; margin-bottom: 25px; }
        .question-form, .question-list { margin-top: 30px; }
        .question-card { background: #f0f0f0; padding: 15px; margin-bottom: 15px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .question-card strong { color: #444; }
        .edit-link { float: right; color: #1e90ff; font-weight: 600; }
        .edit-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="container">
    <h2>Manage Quiz</h2>
    <a href="teacher_dashboard.php">Back to Dashboard</a>

    <div class="access-code">
        <h3>Set Quiz Access Code</h3>
        <form method="post" style="max-width:400px; margin:auto;">
            <input type="text" name="access_code" value="<?= htmlspecialchars($quiz_code) ?>" placeholder="Enter access code">
            <button type="submit" name="update_code">Save Code</button>
            <button type="submit" name="generate_code">Generate Random Code</button>
        </form>
        <?php if($quiz_code): ?>
            <p><b>Current Quiz Access Code:</b> <?= htmlspecialchars($quiz_code) ?></p>
        <?php else: ?>
            <p>This quiz has <b>no access code</b>. Any student can take it.</p>
        <?php endif; ?>
    </div>

    <div class="question-form">
        <h3>Add Question</h3>
        <form method="post">
            <input type="text" name="question_text" placeholder="Question" required>
            <input type="text" name="options[]" placeholder="Option 1" required>
            <input type="text" name="options[]" placeholder="Option 2" required>
            <input type="text" name="options[]" placeholder="Option 3" required>
            <input type="text" name="options[]" placeholder="Option 4" required>
            <input type="number" name="correct" min="1" max="4" placeholder="Correct Option (1-4)" required>
            <input type="text" name="explanation" placeholder="Explanation (optional)">
            <button type="submit">Add Question</button>
        </form>
    </div>

    <div class="question-list">
        <h3>Questions</h3>
        <?php while($q = $questions->fetch_assoc()): ?>
            <div class="question-card">
                <strong><?= htmlspecialchars($q['question_text']) ?></strong> - <?= htmlspecialchars($q['explanation']) ?>
                <a class="edit-link" href="edit_question.php?question_id=<?= $q['id'] ?>">Edit</a>
            </div>
        <?php endwhile; ?>
    </div>
</div>
</body>
</html>
