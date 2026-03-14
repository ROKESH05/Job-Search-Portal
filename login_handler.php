<?php
// login_handler.php
include 'login.php'; // Include the database connection

// Check if form data is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve and sanitize user inputs
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check if email and password match in the database
    $sql = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows === 1) {
        // Successful login, redirect to the main page (e.g., `index.html`)
        header('C:\Users\Rokesh G\OneDrive\Desktop\Html Project CA - 3/index.html');
        exit();
    } else {
        // Login failed, redirect back to the login page with an error message
        header('Location: ../login.php?error=invalid_credentials');
        exit();
    }
}

// Close the connection
$conn->close();
?>
