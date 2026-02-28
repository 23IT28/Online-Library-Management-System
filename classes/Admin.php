<?php
require_once __DIR__ . '/../config/database.php';

class Admin {
    private $conn;

    public function __construct() {
        $this->conn = $GLOBALS['conn'];
    }

    public function login($username, $password) {
        $stmt = $this->conn->prepare("SELECT id, username FROM admin WHERE username = ? AND password = ?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 1) {
            return $result->fetch_assoc();
        }
        return false;
    }
}
?>
