<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

require_once '../../classes/Book.php';
require_once '../../classes/Issue.php';

$book = new Book();
$issue = new Issue();

$books = $book->getAllBooks();
$issues = $issue->getAllIssues();
$pending_requests = $issue->getPendingRequests();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Admin Dashboard</h2>
        <nav>
            <a href="manage_books.php">Manage Books</a>
            <a href="manage_requests.php">Manage Requests</a>
            <a href="manage_issues.php">Manage Issues</a>
            <a href="manage_users.php">Manage Users</a>
            <a href="logout.php">Logout</a>
        </nav>

        <h3>Quick Stats</h3>
        <p>Total Books: <?php echo count($books); ?></p>
        <p>Active Issues: <?php echo count($issues); ?></p>
        <p>Pending Requests: <?php echo count($pending_requests); ?></p>
    </div>
</body>
</html>
