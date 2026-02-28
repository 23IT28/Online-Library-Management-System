<?php
session_start();
require_once '../../classes/User.php';

$user = new User();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $logged_in_user = $user->login($email, $password);
    if ($logged_in_user) {
        $_SESSION['user_id'] = $logged_in_user['id'];
        $_SESSION['user_name'] = $logged_in_user['name'];
        header('Location: dashboard.php');
        exit();
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Student Login</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button class = "btn-green" type="submit">Login</button>
        </form>
        <p><a href="register.php">Register</a> | <a href="forgot_password.php">Forgot Password</a></p>
    </div>
</body>
</html>
