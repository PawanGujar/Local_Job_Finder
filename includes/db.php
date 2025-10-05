<?php
$host = 'localhost'; // Database host
$db = 'local_jobs';  // Database name
$user = 'root';      // Database user
$password = '';      // Database password

// Create connection
$conn = new mysqli($host, $user, $password, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
