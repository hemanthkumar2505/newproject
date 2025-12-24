<?php
session_start();
include 'config.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'student'){
    header("Location: login.php");
    exit;
}

if(!isset($_POST['quiz_id'])){
    $error = "No quiz selected!";
} else {
    $quiz_id = $_POST['quiz_id'];

    // Fetch quiz info
    $stmt = $conn->prepare("SELECT * FROM quizzes WHERE id=?");
    $stmt->bind_param("i", $quiz_id);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows == 1) {
        $quiz = $res->fetch_assoc();
        $quiz_code = $quiz['access_code'];

        // If form is submitted with code
        if(isset($_POST['code'])){
            $code = $_POST['code'];

            if($quiz_code === null || $quiz_code === '' || $quiz_code === $code){
                header("Location: take_quiz.php?quiz_id=$quiz_id");
                exit;
            } else {
                $error = "Incorrect access code!";
            }
        }
    } else {
        $error = "Quiz not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Access Quiz</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin:0; padding:0; font-family: 'Poppins', sans-serif; }
        body { 
            background: url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1950&q=80') no-repeat center center fixed; 
            background-size: cover; 
            min-height: 100vh; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            padding: 20px;
        }
        .container { 
            background: rgba(0,0,0,0.75); 
            padding: 30px; 
            border-radius: 12px; 
            width: 100%; 
            max-width: 400px; 
            text-align: center; 
            color: #fff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.5);
        }
        h2 { margin-bottom: 20px; color: #FFD700; }
        input[type=text] { 
            width: 100%; 
            padding: 12px; 
            margin: 10px 0; 
            border-radius: 6px; 
            border: none; 
        }
        button { 
            width: 100%; 
            padding: 12px; 
            margin-top: 10px; 
            border: none; 
            border-radius: 6px; 
            background: linear-gradient(45deg, #1dd1a1, #10ac84); 
            color: #fff; 
            font-size: 16px; 
            font-weight: 600; 
            cursor: pointer; 
            transition: all 0.3s;
        }
        button:hover { 
            box-shadow: 0 0 12px #1dd1a1; 
        }
        .error { color: #ff6b6b; margin-bottom: 15px; font-weight: 600; }
        .info { margin-bottom: 15px; font-size: 14px; color: #ddd; }
        a { display: block; margin-top: 20px; color: #FFD700; text-decoration: none; font-weight: 600; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="container">
    <h2>Access Quiz</h2>

    <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

    <?php if(isset($quiz) && $quiz['access_code'] != null && $quiz['access_code'] != ''): ?>
        <div class="info">This quiz requires an access code.</div>
        <form method="post">
            <input type="hidden" name="quiz_id" value="<?= $quiz_id ?>">
            <input type="text" name="code" placeholder="Enter access code" required>
            <button type="submit">Enter Quiz</button>
        </form>
    <?php elseif(isset($quiz)): ?>
        <div class="info">This quiz has no access code. Click below to start:</div>
        <form method="post">
            <input type="hidden" name="quiz_id" value="<?= $quiz_id ?>">
            <button type="submit" name="code">Start Quiz</button>
        </form>
    <?php endif; ?>

    <a href="student_dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>
