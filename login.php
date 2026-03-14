<?php
// db_connect.php
$host = 'localhost'; // Database host
$db = 'login page';  // Database name
$user = 'root';      // Database username
$password = '';      // Database password

// Create a connection
$conn = new mysqli($host, $user, $password, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
