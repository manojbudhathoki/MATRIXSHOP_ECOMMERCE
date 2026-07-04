<!-- Processes input from login and registration forms, updates $_SESSION, and handles logouts. -->

<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/User.php';

class AuthController {
    private $userModel;
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->userModel = new User($conn);
    }

    public function handleRegister() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            // Capture selected role safely
            $role = isset($_POST['role']) ? $_POST['role'] : 'customer'; 

            if (!empty($name) && !empty($email) && !empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                // Use the controller's DB connection instead of accessing User's private property
                $stmt = $this->conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);
                
                if ($stmt->execute()) {
                    header("Location: login.php?success=registered");
                    exit;
                } else {
                    return "Email already exists or registration failed.";
                }
            }
            return "All fields are required.";
        }
    }

    public function handleLogin() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email']);
            $password = $_POST['password'];

            $user = $this->userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role']; // Store role in session
                
                // Redirect based on privilege matrix
                if ($user['role'] === 'admin') {
                    header("Location: ../../../public/admin_dashboard.php");
                } elseif ($user['role'] === 'seller') {
                    header("Location: ../../../public/seller_dashboard.php");
                } else {
                    header("Location: ../../../public/index.php");
                }
                exit;
            }
            return "Invalid email or password.";
        }
    }

    public function logout() {
        session_start();
        session_destroy();
        header("Location: ../app/Views/auth/login.php");
        exit;
    }
}