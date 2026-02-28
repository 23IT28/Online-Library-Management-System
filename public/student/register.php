<?php
require_once '../../classes/User.php';

$user = new User();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $register_number = $_POST['register_number'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($user->register($name, $register_number, $email, $password)) {
        $success = "Registration successful. You can now login.";
    } else {
        $error = "Registration failed. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Student Registration</h2>
        <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="register_number">Register Number:</label>
            <input type="text" id="register_number" name="register_number" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button class="btn btn-blue" type="submit">Register</button>
        </form>
        <p><a href="login.php">Login</a></p>
    </div>
</body>
</html>
