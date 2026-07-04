<!-- Handles user insertion and verification against the database. -->

<?php
// app/Models/User.php
class User {
    private $db;

    public function __construct($db_connection) {
        $this->db = $db_connection;
    }

    // Register a new user with a hashed password
    public function register($name, $email, $password) {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hashed_password);
        return $stmt->execute();
    }

    // Find user by email for login verification
    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}