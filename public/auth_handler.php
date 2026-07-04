<!-- Because logout actions usually happen from the global header navigation across multiple pages, a small script handles destroying the session. -->

<?php
require_once '../config/database.php';
require_once '../app/Controllers/AuthController.php';

$auth = new AuthController($conn);

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $auth->logout();
} else {
    header("Location: index.php");
    exit;
}