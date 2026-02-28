<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once '../../classes/Book.php';

$book = new Book();
$ebook_id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$ebook_id) {
    header('Location: ebooks.php');
    exit();
}

$ebook = $book->getBookById($ebook_id);

if (!$ebook || !$ebook['is_ebook'] || !file_exists($ebook['pdf_path'])) {
    header('Location: ebooks.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Read E-Book: <?php echo htmlspecialchars($ebook['title']); ?></title>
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
        <h1><?php echo htmlspecialchars($ebook['title']); ?> by <?php echo htmlspecialchars($ebook['author']); ?></h1>
        <iframe src="<?php echo '../../' . str_replace('../../', '', $ebook['pdf_path']); ?>" width="100%" height="600px"></iframe>
        <div class="mt-3">
            <a href="download_ebook.php?id=<?php echo $ebook['id']; ?>" class="btn btn-primary">Download PDF</a>
            <a href="ebooks.php" class="btn btn-secondary">Back to E-Books</a>
        </div>
    </div>
</body>
</html>
