<?php
$host = "localhost"; // Keep this as localhost without a port number first
$user = "root";
$password = "9217@Raicy";
$dbname = "ecommerce_db";

// Attempt to connect
$conn = new mysqli($host, $user, $password, $dbname);

// If that fails due to ports, PHP will use this fallback block automatically
if ($conn->connect_error) {
    $host = "localhost:3306"; 
    $conn = new mysqli($host, $user, $password, $dbname);
}

// Check final connection state
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>