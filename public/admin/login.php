<?php
session_start();
require_once '../../classes/Admin.php';

$admin = new Admin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $logged_in_admin = $admin->login($username, $password);
    if ($logged_in_admin) {
        $_SESSION['admin_id'] = $logged_in_admin['id'];
        $_SESSION['admin_username'] = $logged_in_admin['username'];
        header('Location: dashboard.php');
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Admin Login</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button class="btn btn-green" type="submit">Login</button>
        </form>
    </div>
</body>
</html>
