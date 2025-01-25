<?php
include 'connection.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $password2 = $_POST['password2'];
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    $hashed_password2 = password_hash($password2, PASSWORD_BCRYPT);


    
    $checkEmailStmt = $con->prepare("SELECT email FROM login WHERE email = ?");
    $checkEmailStmt->bind_param("s", $email);
    $checkEmailStmt->execute();
    $checkEmailStmt->store_result();

    if ($checkEmailStmt->num_rows > 0) {
        echo "<h1><center>Error: Email already exists</center></h1>";
        echo "Please<a href='login.html'>Register</a> again.";
    } else {
        
        $stmt = $con->prepare("INSERT INTO login (username, firstname, lastname, email, password, password2) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $username, $firstname, $lastname, $email, $hashed_password, $hashed_password2);

        if ($stmt->execute()) {
            echo "<h1><center>Account created successfully</center></h1>";
            echo"Thanks for signing up, $username! You can now log in using your email and password.";
            echo "You can will be redirected to the login page in 3 seconnds";
            header("refresh:3; url=login2.html");

        } else {
            echo"Error: ". $stmt->error;
        }

        $stmt->close();
    }

    $checkEmailStmt->close();
    $con->close();
}
?>