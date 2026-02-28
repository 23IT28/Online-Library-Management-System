<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

require_once '../../classes/User.php';

$user = new User();

$users = $user->getAllUsers();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Manage Users</h2>

        <table>
            <tr>
                <th>Name</th>
                <th>Register Number</th>
                <th>Email</th>
                <th>Created At</th>
            </tr>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><?php echo $u['name']; ?></td>
                <td><?php echo $u['register_number']; ?></td>
                <td><?php echo $u['email']; ?></td>
                <td><?php echo $u['created_at']; ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
