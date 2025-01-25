<?php
session_start();  
    include('connection.php');  
    $username = $_POST['username_email'];
    $email = $_POST['username_email'];
    $password = $_POST['password'];  
      
        $username = stripcslashes($username);
        $email = stripcslashes($email);
        $password = stripcslashes($password); 
        $username = mysqli_real_escape_string($con, $username);
        $email = mysqli_real_escape_string($con, $email);
        $password = mysqli_real_escape_string($con, $password);  
      
        $sql = "select *from login where (email = '$email' OR username='$username') and password = '$password'";
        $result = mysqli_query($con, $sql);
        $row = mysqli_fetch_array($result, MYSQLI_BOTH);
        $count = mysqli_num_rows($result);
        
        //echo"<script> console.log($count)</script>";
          
        if($count==1){
            $_SESSION ["username"] = $row["username"];
            $_SESSION ["email"] = $row["email"];
            echo "<h1><center> Login successful </center></h1>";
            echo"Please wait while we redirect you to the dashboard...<meta http-equiv='refresh' content=3;url='dashboard.php'>"; 
        }  
        else{  
            echo "<h1> Login failed! Invalid email or password.</h1>";
            echo"Please <a href='login2.html'>login</a> again.";  
        }
?>