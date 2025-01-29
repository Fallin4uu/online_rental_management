<?php
session_start();
include('connection.php');

// Get form input
$username_or_email = $_POST['username_email'];
$password = $_POST['password'];

// Sanitize input
$username_or_email = mysqli_real_escape_string($con, $username_or_email);
$password = mysqli_real_escape_string($con, $password);

// Query to fetch user by username or email
$sql = "SELECT * FROM login WHERE email = ? OR username = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("ss", $username_or_email, $username_or_email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Check if user exists
    if ($user && password_verify($password, $user['password'])) {
        
        // session_start();
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        echo "<h1><center> Login successful </center></h1>";
        echo"Please wait while we redirect you to the dashboard...<meta http-equiv='refresh' content=3;url='dashboard.php'>";
    } else {
        $error_message = "Failed to login. Please check your username or password.";
    }
