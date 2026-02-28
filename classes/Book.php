<?php
require_once __DIR__ . '/../config/database.php';

class Book {
    private $conn;

    public function __construct() {
        $this->conn = $GLOBALS['conn'];
    }

    public function addBook($title, $author, $publisher, $edition, $category, $isbn, $quantity) {
        $stmt = $this->conn->prepare("INSERT INTO books (title, author, publisher, edition, category, isbn, quantity, available_quantity) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $available_quantity = $quantity;
        $stmt->bind_param("ssssssii", $title, $author, $publisher, $edition, $category, $isbn, $quantity, $available_quantity);
        return $stmt->execute();
    }

    public function getAllBooks() {
        $stmt = $this->conn->prepare("SELECT * FROM books");
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getBookById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM books WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function updateBook($id, $title, $author, $publisher, $edition, $category, $isbn, $quantity) {
        $stmt = $this->conn->prepare("UPDATE books SET title = ?, author = ?, publisher = ?, edition = ?, category = ?, isbn = ?, quantity = ?, available_quantity = ? WHERE id = ?");
        $available_quantity = $quantity;
        $stmt->bind_param("ssssssiii", $title, $author, $publisher, $edition, $category, $isbn, $quantity, $available_quantity, $id);
        return $stmt->execute();
    }

    public function deleteBook($id) {
        $stmt = $this->conn->prepare("DELETE FROM books WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function searchBooks($query) {
        $stmt = $this->conn->prepare("SELECT * FROM books WHERE title LIKE ? OR author LIKE ? OR category LIKE ? OR isbn LIKE ?");
        $search = "%$query%";
        $stmt->bind_param("ssss", $search, $search, $search, $search);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getEBooks() {
        $stmt = $this->conn->prepare("SELECT * FROM books WHERE is_ebook = TRUE");
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function uploadEBook($title, $author, $publisher, $edition, $category, $isbn, $pdf_path) {
        $stmt = $this->conn->prepare("INSERT INTO books (title, author, publisher, edition, category, isbn, quantity, available_quantity, pdf_path, is_ebook) VALUES (?, ?, ?, ?, ?, ?, 1, 1, ?, TRUE)");
        $stmt->bind_param("ssssssss", $title, $author, $publisher, $edition, $category, $isbn, $pdf_path);
        return $stmt->execute();
    }

    public function updateEBook($id, $title, $author, $publisher, $edition, $category, $isbn, $pdf_path) {
        $stmt = $this->conn->prepare("UPDATE books SET title = ?, author = ?, publisher = ?, edition = ?, category = ?, isbn = ?, pdf_path = ? WHERE id = ? AND is_ebook = TRUE");
        $stmt->bind_param("sssssssi", $title, $author, $publisher, $edition, $category, $isbn, $pdf_path, $id);
        return $stmt->execute();
    }
}
?>
