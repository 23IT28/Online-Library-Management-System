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

// Set headers for download
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . basename($ebook['pdf_path']) . '"');
header('Content-Length: ' . filesize($ebook['pdf_path']));

// Output the file
readfile($ebook['pdf_path']);
exit();
?>
