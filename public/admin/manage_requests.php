<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

require_once '../../classes/Issue.php';

$issue = new Issue();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['approve'])) {
        $issue->approveRequest($_POST['request_id']);
        $success = "Request approved.";
    } elseif (isset($_POST['reject'])) {
        $issue->rejectRequest($_POST['request_id']);
        $success = "Request rejected.";
    }
}

$requests = $issue->getPendingRequests();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Requests</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Manage Requests</h2>
        <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

        <table>
            <tr>
                <th>User</th>
                <th>Book</th>
                <th>Request Date</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($requests as $req): ?>
            <tr>
                <td><?php echo $req['name']; ?></td>
                <td><?php echo $req['title']; ?></td>
                <td><?php echo $req['request_date']; ?></td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                        <button type="submit" name="approve">Approve</button>
                        <button type="submit" name="reject">Reject</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
