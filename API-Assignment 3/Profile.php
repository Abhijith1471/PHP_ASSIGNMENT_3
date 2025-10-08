<?php
include 'db.php';

class Profile {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function addProfile($name, $email, $bio, $image) {
        $stmt = $this->conn->prepare("INSERT INTO users (name, email, bio, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $bio, $image);
        $stmt->execute();
        $stmt->close();
    }

    public function getProfiles() {
        $stmt = $this->conn->prepare("SELECT * FROM users");
        $stmt->execute();
        $result = $stmt->get_result();
        $profiles = [];
        while ($row = $result->fetch_assoc()) {
            $profiles[] = $row;
        }
        $stmt->close();
        return $profiles;
    }

    public function getProfileById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $data;
    }
}
?>
