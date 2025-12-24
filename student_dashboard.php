<?php
session_start();
include 'config.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'student'){
    header("Location: login.php");
    exit;
}

$search = $_GET['search'] ?? '';
$code_error = '';

// 🔹 Join quiz directly by access code
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['join_code'])) {
    $join_code = trim($_POST['join_code']);

    $stmt = $conn->prepare("SELECT id FROM quizzes WHERE access_code=?");
    $stmt->bind_param("s", $join_code);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $quiz = $res->fetch_assoc();
        header("Location: take_quiz.php?quiz_id=".$quiz['id']);
        exit;
    } else {
        $code_error = "Invalid access code!";
    }
}

// 🔹 Fetch quizzes (latest first + search)
$stmt = $conn->prepare("
    SELECT quizzes.*, users.name AS teacher_name 
    FROM quizzes 
    JOIN users ON quizzes.teacher_id = users.id
    WHERE quizzes.title LIKE ? OR users.name LIKE ?
    ORDER BY quizzes.id DESC
");
$term = "%$search%";
$stmt->bind_param("ss", $term, $term);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin:0; padding:0; font-family: 'Poppins', sans-serif; }
        body { 
            background: url('https://images.unsplash.com/photo-1531219432768-3e9c48d55f48?auto=format&fit=crop&w=1950&q=80') no-repeat center center fixed; 
            background-size: cover;
            min-height: 100vh; 
            padding: 20px;
            color: #fff;
        }
        .container { 
            max-width: 900px; 
            margin: auto; 
            background: rgba(0,0,0,0.75); 
            padding: 25px; 
            border-radius: 14px;
        }
        .header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 25px; 
        }
        .header a { color: #FFD700; text-decoration: none; margin-left: 10px; font-weight: 600; }

        h2 { text-align: center; margin: 25px 0; color: #FFD700; }

        .search-box, .join-box {
            margin-bottom: 20px;
        }

        .search-box form,
        .join-box form {
            display: flex;
            gap: 10px;
        }

        input[type=text] { 
            padding: 10px; 
            border-radius: 6px; 
            border: none; 
            flex: 1;
        }

        button {
            padding: 10px 18px;
            background: linear-gradient(45deg, #ff6b6b, #f06595);
            border: none;
            border-radius: 6px;
            color: #fff;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }
        button:hover { box-shadow: 0 0 10px #FFD700; }

        .take-btn {
            background: linear-gradient(45deg, #1dd1a1, #10ac84);
        }

        .quiz-card {
            background: rgba(255, 255, 255, 0.12);
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
        }

        .quiz-info { font-size: 18px; font-weight: 500; }

        .error {
            color: #ff6b6b;
            font-weight: 600;
            margin-top: 8px;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <div>Welcome, <?= htmlspecialchars($_SESSION['name']) ?> (Student)</div>
        <div>
            <a href="change_password.php">Change Password</a> |
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <!-- 🔍 SEARCH WITH BUTTON -->
    <div class="search-box">
        <form method="get">
            <input type="text" name="search" placeholder="Search quiz or teacher name..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Search</button>
        </form>
    </div>

    <!-- 🔑 JOIN BY ACCESS CODE -->
    <div class="join-box">
        <form method="post">
            <input type="text" name="join_code" placeholder="Enter access code to join quiz directly" required>
            <button type="submit">Join Quiz</button>
        </form>
        <?php if($code_error): ?>
            <div class="error"><?= $code_error ?></div>
        <?php endif; ?>
    </div>

    <h2>Available Quizzes</h2>

    <?php while($row = $result->fetch_assoc()): ?>
        <div class="quiz-card">
            <div class="quiz-info">
                <strong><?= htmlspecialchars($row['title']) ?></strong><br>
                <small>By <?= htmlspecialchars($row['teacher_name']) ?></small>
            </div>
            <div>
                <?php if($row['access_code']): ?>
                    <form method="post" action="access_quiz.php">
                        <input type="hidden" name="quiz_id" value="<?= $row['id'] ?>">
                        <input type="text" name="code" placeholder="Access code" required>
                        <button type="submit">Enter Quiz</button>
                    </form>
                <?php else: ?>
                    <a href="take_quiz.php?quiz_id=<?= $row['id'] ?>">
                        <button class="take-btn">Take Quiz</button>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>

</div>

</body>
</html>
