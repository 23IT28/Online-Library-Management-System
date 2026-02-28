<?php
require_once __DIR__ . '/../config/database.php';

class Issue {
    private $conn;

    public function __construct() {
        $this->conn = $GLOBALS['conn'];
    }

    public function requestBook($user_id, $book_id) {
        // Validate user exists
        $user_check = $this->conn->prepare("SELECT id FROM users WHERE id = ?");
        $user_check->bind_param("i", $user_id);
        $user_check->execute();
        if ($user_check->get_result()->num_rows == 0) {
            echo "Execute failed: Invalid user ID";
            return false;
        }

        // Validate book exists
        $book_check = $this->conn->prepare("SELECT id FROM books WHERE id = ?");
        $book_check->bind_param("i", $book_id);
        $book_check->execute();
        if ($book_check->get_result()->num_rows == 0) {
            echo "Execute failed: Invalid book ID";
            return false;
        }

        $stmt = $this->conn->prepare("INSERT INTO requests (user_id, book_id, request_date, status) VALUES (?, ?, NOW(), 'pending')");
        if (!$stmt) {
            echo "Prepare failed: " . $this->conn->error;
            return false;
        }
        $stmt->bind_param("ii", $user_id, $book_id);
        if (!$stmt->execute()) {
            echo "Execute failed: " . $stmt->error;
            return false;
        }
        return true;
    }

    public function issueBook($user_id, $book_id) {
        $stmt = $this->conn->prepare("INSERT INTO issues (user_id, book_id, issue_date, due_date, status) VALUES (?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 14 DAY), 'issued')");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("ii", $user_id, $book_id);
        if ($stmt->execute()) {
            $this->conn->query("UPDATE books SET available_quantity = available_quantity - 1 WHERE id = $book_id");
            return true;
        }
        return false;
    }

    public function returnBook($issue_id) {
        $stmt = $this->conn->prepare("UPDATE issues SET return_date = NOW(), status = 'returned' WHERE id = ?");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("i", $issue_id);
        if ($stmt->execute()) {
            $issue = $this->getIssueById($issue_id);
            $this->conn->query("UPDATE books SET available_quantity = available_quantity + 1 WHERE id = {$issue['book_id']}");
            return true;
        }
        return false;
    }

    public function getIssuesByUser($user_id) {
        $stmt = $this->conn->prepare("SELECT issues.*, books.title FROM issues JOIN books ON issues.book_id = books.id WHERE issues.user_id = ?");
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getAllIssues() {
        $stmt = $this->conn->prepare("SELECT issues.*, books.title, users.name FROM issues JOIN books ON issues.book_id = books.id JOIN users ON issues.user_id = users.id");
        if (!$stmt) {
            return [];
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getIssueById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM issues WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getPendingRequests() {
        $stmt = $this->conn->prepare("SELECT requests.*, books.title, users.name FROM requests JOIN books ON requests.book_id = books.id JOIN users ON requests.user_id = users.id WHERE requests.status = 'pending'");
        if (!$stmt) {
            return [];
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function approveRequest($request_id) {
        $stmt = $this->conn->prepare("SELECT * FROM requests WHERE id = ?");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("i", $request_id);
        $stmt->execute();
        $request = $stmt->get_result()->fetch_assoc();
        if (!$request) {
            return false; // Request not found
        }
        if ($this->issueBook($request['user_id'], $request['book_id'])) {
            $update_stmt = $this->conn->prepare("UPDATE requests SET status = 'approved' WHERE id = ?");
            $update_stmt->bind_param("i", $request_id);
            if ($update_stmt->execute()) {
                return true;
            }
        }
        return false;
    }

    public function rejectRequest($request_id) {
        $stmt = $this->conn->prepare("UPDATE requests SET status = 'rejected' WHERE id = ?");
        $stmt->bind_param("i", $request_id);
        return $stmt->execute();
    }

    public function getRequestsByUser($user_id) {
        $stmt = $this->conn->prepare("SELECT requests.*, books.title FROM requests JOIN books ON requests.book_id = books.id WHERE requests.user_id = ?");
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
?>
