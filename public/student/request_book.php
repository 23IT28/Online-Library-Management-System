<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once '../../classes/User.php';
require_once '../../classes/Issue.php';

$user = new User();
$issue = new Issue();

// Verify user still exists
$current_user = $user->getUserById($_SESSION['user_id']);
if (!$current_user) {
    session_destroy();
    header('Location: login.php?error=user_not_found');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $book_id = $_POST['book_id'];
    if ($issue->requestBook($_SESSION['user_id'], $book_id)) {
        $success = "Book requested successfully.";
    } else {
        $error = "Failed to request book.";
    }
}

$book_id = isset($_GET['book_id']) ? $_GET['book_id'] : '';

if (empty($book_id)) {
    $error = "Invalid book ID.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Book</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Request Book</h2>
        <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

        <?php if (!empty($book_id)): ?>
        <form method="POST">
            <input type="hidden" name="book_id" value="<?php echo htmlspecialchars($book_id); ?>">
            <p>Are you sure you want to request this book?</p>
            <button type="submit">Yes, Request</button>
        </form>
        <?php endif; ?>

        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
