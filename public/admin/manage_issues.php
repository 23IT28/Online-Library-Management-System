<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

require_once '../../classes/Issue.php';

$issue = new Issue();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['return'])) {
    $issue->returnBook($_POST['issue_id']);
    $success = "Book returned.";
}

$issues = $issue->getAllIssues();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Issues</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Manage Issues</h2>
        <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>

        <table>
            <tr>
                <th>User</th>
                <th>Book</th>
                <th>Issue Date</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($issues as $iss): ?>
            <tr>
                <td><?php echo $iss['name']; ?></td>
                <td><?php echo $iss['title']; ?></td>
                <td><?php echo $iss['issue_date']; ?></td>
                <td><?php echo $iss['due_date']; ?></td>
                <td><?php echo $iss['status']; ?></td>
                <td>
                    <?php if ($iss['status'] == 'issued'): ?>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="issue_id" value="<?php echo $iss['id']; ?>">
                        <button type="submit" name="return">Return</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
