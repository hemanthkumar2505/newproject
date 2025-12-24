<?php
session_start();
include 'config.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'student'){
    header("Location: login.php");
    exit;
}

$quiz_id = $_GET['quiz_id'];

// Fetch all questions and options
$questions = $conn->query("SELECT * FROM questions WHERE quiz_id=$quiz_id");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $score = 0;
    $student_id = $_SESSION['user_id'];

    // Insert new attempt
    $stmt = $conn->prepare("INSERT INTO attempts (student_id, quiz_id, score) VALUES (?, ?, 0)");
    $stmt->bind_param("ii", $student_id, $quiz_id);
    $stmt->execute();
    $attempt_id = $stmt->insert_id;

    // Process answers
    foreach ($_POST['answers'] as $question_id => $option_id) {
        $option = $conn->query("SELECT is_correct FROM options WHERE id=$option_id")->fetch_assoc();
        if ($option['is_correct']) $score++;

        $stmt2 = $conn->prepare("INSERT INTO student_answers (attempt_id, question_id, selected_option) VALUES (?,?,?)");
        $stmt2->bind_param("iii", $attempt_id, $question_id, $option_id);
        $stmt2->execute();
    }

    // Update score
    $conn->query("UPDATE attempts SET score=$score WHERE id=$attempt_id");
    header("Location: result.php?attempt_id=$attempt_id");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Take Quiz</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #222;
        }
        .quiz-container {
            max-width: 800px;
            margin: auto;
            padding: 20px;
        }
        .question-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            transition: 0.3s;
        }
        .question-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }
        .question-text {
            font-weight: bold;
            margin-bottom: 15px;
            font-size: 18px;
        }
        .option {
            display: block;
            margin-bottom: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.2s;
        }
        .option input[type="radio"] {
            margin-right: 10px;
            accent-color: #ff758c;
            transform: scale(1.2);
        }
        .option:hover {
            background: #f0f8ff;
            padding: 5px 10px;
            border-radius: 6px;
        }
        .submit-btn {
            display: block;
            width: 100%;
            padding: 12px;
            background: linear-gradient(45deg, #ff758c, #ff7eb3);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            cursor: pointer;
            transition: 0.3s;
        }
        .submit-btn:hover {
            background: linear-gradient(45deg, #ff7eb3, #ff758c);
            box-shadow: 0 4px 15px rgba(255,126,179,0.5);
        }
        .back-link {
            display: block;
            text-align: center;
            margin-bottom: 20px;
            color: #007bff;
            text-decoration: none;
            font-weight: 600;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="quiz-container">
    <h2>Take Quiz</h2>

    <a href="student_dashboard.php" class="back-link">&larr; Back to Dashboard</a>

    <form method="post">
    <?php while($q = $questions->fetch_assoc()): ?>
        <div class="question-card">
            <div class="question-text"><?= htmlspecialchars($q['question_text']) ?></div>
            <?php
            $options = $conn->query("SELECT * FROM options WHERE question_id=".$q['id']);
            while($opt = $options->fetch_assoc()):
            ?>
                <label class="option">
                    <input type="radio" name="answers[<?= $q['id'] ?>]" value="<?= $opt['id'] ?>" required>
                    <?= htmlspecialchars($opt['option_text']) ?>
                </label>
            <?php endwhile; ?>
        </div>
    <?php endwhile; ?>
        <button type="submit" class="submit-btn">Submit Quiz</button>
    </form>
</div>

</body>
</html>
