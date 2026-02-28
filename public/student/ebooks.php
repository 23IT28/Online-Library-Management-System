<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once '../../classes/Book.php';

$book = new Book();
$ebooks = $book->getEBooks();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Books</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <nav>
        <ul class="nav-list">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="ebooks.php">E-Books</a></li>
            <li><a href="request_book.php">Request Book</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <h1>E-Books</h1>

        <div class="grid grid-3">
            <?php foreach ($ebooks as $ebook): ?>
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title"><?php echo htmlspecialchars($ebook['title']); ?></h2>
                </div>
                <div class="card-body">
                    <p><strong>Author:</strong> <?php echo htmlspecialchars($ebook['author']); ?></p>
                    <p><strong>Category:</strong> <?php echo htmlspecialchars($ebook['category']); ?></p>
                    <div class="mt-3">
                        <a href="read_ebook.php?id=<?php echo $ebook['id']; ?>" class="btn btn-primary">Read Online</a>
                        <a href="download_ebook.php?id=<?php echo $ebook['id']; ?>" class="btn btn-secondary">Download PDF</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
