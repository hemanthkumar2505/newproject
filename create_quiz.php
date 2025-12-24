<?php
session_start();
include 'config.php';
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher'){
    header("Location: login.php");
    exit;
}

// Function to generate random 6-character code
function generateRandomCode($length = 6) {
    return substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, $length);
}

$generated_code = null; // Store generated code to display

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $access_code = null;

    if (!empty($_POST['access_code'])) {
        $access_code = $_POST['access_code'];
    } elseif (isset($_POST['generate_code'])) {
        $access_code = generateRandomCode();
        $generated_code = $access_code;
    }

    $teacher_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO quizzes (teacher_id, title, description, access_code) VALUES (?,?,?,?)");
    $stmt->bind_param("isss", $teacher_id, $title, $description, $access_code);
    if ($stmt->execute()) {
        $quiz_id = $stmt->insert_id;
        header("Location: manage_quiz.php?id=$quiz_id&code=$access_code");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Quiz</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin:0; padding:0; font-family: 'Poppins', sans-serif; }
        body { 
            background: url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1950&q=80') no-repeat center center fixed; 
            background-size: cover; 
            display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px;
        }
        .container { 
            background: rgba(0,0,0,0.8); padding: 30px; border-radius: 12px; width: 100%; max-width: 500px; color: #fff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.5); 
        }
        h2 { text-align: center; margin-bottom: 20px; color: #FFD700; }
        input[type=text], textarea { 
            width: 100%; padding: 12px; margin: 10px 0; border-radius: 6px; border: none;
        }
        button { 
            width: 100%; padding: 12px; margin-top: 10px; border: none; border-radius: 6px; 
            background: linear-gradient(45deg, #1dd1a1, #10ac84); color: #fff; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s;
        }
        button:hover { box-shadow: 0 0 12px #1dd1a1; }
        label { font-weight: 600; display: block; margin-top: 10px; }
        .checkbox { margin-top: 5px; }
        a { display: block; margin-top: 20px; text-align: center; color: #FFD700; text-decoration: none; font-weight: 600; }
        a:hover { text-decoration: underline; }
        .generated-code { color: #4cd137; font-weight: 600; margin-top: 15px; text-align: center; }
    </style>
</head>
<body>

<div class="container">
    <h2>Create New Quiz</h2>

    <form method="post">
        <label>Title:</label>
        <input type="text" name="title" placeholder="Quiz Title" required>

        <label>Description:</label>
        <textarea name="description" placeholder="Quiz Description"></textarea>

        <label>Access Code (optional):</label>
        <input type="text" name="access_code" placeholder="Enter code for restricted quiz">

        <div class="checkbox">
            <input type="checkbox" name="generate_code" value="1" id="generate_code">
            <label for="generate_code" style="display:inline;">Generate Random Access Code</label>
        </div>

        <button type="submit">Create Quiz</button>
    </form>

    <?php if ($generated_code): ?>
        <div class="generated-code">Generated Access Code: <b><?= htmlspecialchars($generated_code) ?></b></div>
    <?php endif; ?>

    <a href="teacher_dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>
