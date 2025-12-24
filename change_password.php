<?php
session_start();
include 'config.php';

// Make sure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Fetch current password from DB
    $stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if (!password_verify($current_password, $result['password'])) {
        $error = "Current password is incorrect!";
    } elseif ($new_password !== $confirm_password) {
        $error = "New password and confirmation do not match!";
    } else {
        // Update password
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->bind_param("si", $hashed, $_SESSION['user_id']);
        if ($stmt->execute()) {
            $success = "Password changed successfully!";
        } else {
            $error = "Error updating password. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin:0; padding:0; font-family: 'Poppins', sans-serif; }
        body { 
            background: url('https://images.unsplash.com/photo-1522202227003-85f6e4c5e8e7?auto=format&fit=crop&w=1950&q=80') no-repeat center center fixed; 
            background-size: cover; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            padding: 20px;
        }
        .container { 
            background: rgba(0,0,0,0.75); 
            padding: 30px; 
            border-radius: 12px; 
            width: 100%; 
            max-width: 400px; 
            color: #fff;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.5);
        }
        h2 { margin-bottom: 20px; color: #FFD700; }
        input[type=password] { 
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
        button:hover { box-shadow: 0 0 12px #1dd1a1; }
        .error { color: #ff6b6b; margin-bottom: 15px; font-weight: 600; }
        .success { color: #4cd137; margin-bottom: 15px; font-weight: 600; }
        a { display: block; margin-top: 20px; color: #FFD700; text-decoration: none; font-weight: 600; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="container">
    <h2>Change Password</h2>

    <?php if($error != '') echo "<div class='error'>$error</div>"; ?>
    <?php if($success != '') echo "<div class='success'>$success</div>"; ?>

    <form method="post">
        <input type="password" name="current_password" placeholder="Current Password" required>
        <input type="password" name="new_password" placeholder="New Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
        <button type="submit">Change Password</button>
    </form>

    <a href="<?= ($_SESSION['role'] == 'teacher') ? 'teacher_dashboard.php' : 'student_dashboard.php' ?>">Back to Dashboard</a>
</div>

</body>
</html>
