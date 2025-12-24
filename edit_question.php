<?php
session_start();
include 'config.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher'){
    header("Location: login.php");
    exit;
}

$error = '';
$success = '';

$question_id = $_GET['question_id'];

// Fetch the question
$question = $conn->query("SELECT * FROM questions WHERE id=$question_id")->fetch_assoc();
if (!$question) {
    die("Question not found.");
}

// Fetch options
$options = $conn->query("SELECT * FROM options WHERE question_id=$question_id");

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $question_text = $_POST['question_text'];
    $explanation = $_POST['explanation'];
    $correct_index = $_POST['correct'];

    $stmt = $conn->prepare("UPDATE questions SET question_text=?, explanation=? WHERE id=?");
    $stmt->bind_param("ssi", $question_text, $explanation, $question_id);
    if (!$stmt->execute()) {
        $error = "Failed to update question.";
    } else {
        foreach ($_POST['options'] as $key => $option_text) {
            $is_correct = ($key == $correct_index) ? 1 : 0;
            $opt_id = $_POST['option_ids'][$key];
            $stmt2 = $conn->prepare("UPDATE options SET option_text=?, is_correct=? WHERE id=?");
            $stmt2->bind_param("sii", $option_text, $is_correct, $opt_id);
            $stmt2->execute();
        }
        $success = "Question updated successfully!";
        $options = $conn->query("SELECT * FROM options WHERE question_id=$question_id");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Question</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin:0; padding:0; font-family: 'Poppins', sans-serif; }

        body { 
            background: url('https://images.unsplash.com/photo-1581091012184-7c03be1aa9f7?auto=format&fit=crop&w=1950&q=80') no-repeat center center fixed;
            background-size: cover; 
            display: flex; justify-content: center; align-items: center;
            min-height: 100vh; padding: 20px;
        }

        .container { 
            background: rgba(0,0,0,0.85);
            padding: 30px;
            border-radius: 12px;
            width: 100%;
            max-width: 520px;
            color: #fff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.5);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #FFD700;
        }

        .back-btn {
            display: block;
            text-align: center;
            margin-bottom: 20px;
            padding: 12px;
            border-radius: 8px;
            background: linear-gradient(45deg, #576574, #8395a7);
            color: #fff;
            text-decoration: none;
            font-weight: 600;
        }

        .back-btn:hover {
            background: linear-gradient(45deg, #8395a7, #576574);
        }

        label { font-weight: 600; margin-top: 10px; display: block; }

        input[type=text] {
            width: 100%;
            padding: 12px;
            margin: 8px 0 12px;
            border-radius: 6px;
            border: none;
        }

        .radio-wrap {
            margin-bottom: 15px;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(45deg, #1dd1a1, #10ac84);
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }

        button:hover {
            box-shadow: 0 0 15px #1dd1a1;
        }

        .error {
            color: #ff6b6b;
            text-align: center;
            margin-bottom: 10px;
        }

        .success {
            color: #4cd137;
            text-align: center;
            margin-bottom: 10px;
        }

        .bottom-back {
            margin-top: 25px;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Edit Question</h2>

    <!-- 🔙 CLEAR BACK BUTTON (TOP) -->
    <a href="manage_quiz.php?id=<?= $question['quiz_id'] ?>" class="back-btn">
        ← Back to Manage Quiz
    </a>

    <?php if($error) echo "<p class='error'>$error</p>"; ?>
    <?php if($success) echo "<p class='success'>$success</p>"; ?>

    <form method="post">
        <label>Question</label>
        <input type="text" name="question_text" value="<?= htmlspecialchars($question['question_text']) ?>" required>

        <label>Explanation</label>
        <input type="text" name="explanation" value="<?= htmlspecialchars($question['explanation']) ?>">

        <?php 
        $i = 0;
        while($opt = $options->fetch_assoc()): ?>
            <label>Option <?= $i+1 ?></label>
            <input type="hidden" name="option_ids[]" value="<?= $opt['id'] ?>">
            <input type="text" name="options[]" value="<?= htmlspecialchars($opt['option_text']) ?>" required>

            <div class="radio-wrap">
                <input type="radio" name="correct" value="<?= $i ?>" <?= $opt['is_correct'] ? 'checked' : '' ?>>
                Mark as Correct
            </div>
        <?php $i++; endwhile; ?>

        <button type="submit">Update Question</button>
    </form>

    <!-- 🔙 CLEAR BACK BUTTON (BOTTOM) -->
    <a href="manage_quiz.php?id=<?= $question['quiz_id'] ?>" class="back-btn bottom-back">
        ← Back to Manage Quiz
    </a>

</div>

</body>
</html>
