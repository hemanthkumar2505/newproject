<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows == 1) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['name'];

            if ($user['role'] == 'teacher') {
                header("Location: teacher_dashboard.php");
            } else {
                header("Location: student_dashboard.php");
            }
            exit;
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body {
            background: url('https://images.unsplash.com/photo-1596496050416-2451f4a6ce2e?auto=format&fit=crop&w=1950&q=80') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            background: rgba(0,0,0,0.85);
            padding: 30px;
            border-radius: 12px;
            width: 100%;
            max-width: 400px;
            color: #fff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.5);
        }
        h2 { text-align: center; margin-bottom: 20px; color: #FFD700; }
        input[type=email], input[type=password] {
            width: 100%; padding: 12px; margin: 10px 0; border-radius: 6px; border: none;
        }
        button {
            width: 100%; padding: 12px; margin-top: 10px; border: none; border-radius: 6px;
            background: linear-gradient(45deg, #1dd1a1, #10ac84); color: #fff; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s;
        }
        button:hover { box-shadow: 0 0 12px #1dd1a1; }
        a { display: block; text-align: center; margin-top: 15px; color: #FFD700; text-decoration: none; font-weight: 600; }
        a:hover { text-decoration: underline; }
        .error { color: #ff6b6b; text-align: center; margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Login</h2>

    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="post">
        Email: <input type="email" name="email" placeholder="Enter your email" required><br>
        Password: <input type="password" name="password" placeholder="Enter your password" required><br>
        <button type="submit">Login</button>
    </form>

    <a href="register.php">Registration</a>
</div>

</body>
</html>
