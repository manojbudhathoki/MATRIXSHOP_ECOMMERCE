<!-- This stops unauthenticated users from executing actions like adding items to a cart. -->

<?php
// app/Middleware/AuthMiddleware.php
class AuthMiddleware {
    public static function enforceAuthentication() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // If user_id is not set in session, block access and boot them to login
       if (!isset($_SESSION['user_id'])) {
            // Point directly to your true login layout view file
            header("Location: ../app/Views/auth/login.php?error=auth_required");
            exit;
        }
    }
}