<!-- This file establishes the connection to your database using standard MySQLi. -->

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start(); // Start sessions globally for auth tracking
}

// How your app uses the new name to establish a connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "new_ecommerce_db";  //Update this match your new DB name

$conn = new mysqli($host, $user, $pass, $dbname);


if ($conn->connect_error) {
    die("Database Connection failed: " . $conn->connect_error);
}