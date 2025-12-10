<?php
require 'functions.php';

if( isset($_POST['register']) ) {

    if( registration($_POST) > 0 ){
        echo "<script>
                alert('Registration Successful!');
              </script>";
              header("Location: login.php");
              exit;
    } else {
        echo mysqli_error($conn);
    }
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
    <style>
        label {
            display: block;
        }
    </style>
</head>
<body>

<h1>Registration Page</h1>
    

<form action="" method="post">
   <ul>
        <li>
            <label for="email">Email :</label>
            <input type="email" name="email" id="email" required>
        </li>
        <li>
            <label for="username">Username :</label>
            <input type="text" name="username" id="username" required>
        </li>
        <li>
            <label for="password">Password :</label>
            <input type="password" name="password" id="password" required>
        </li>
        <li>
            <label for="confirm-password">Confirm Password :</label>
            <input type="password" name="confirm-password" id="confirm-password" required>
        </li>
        <li>
            <button type="submit" name="register">Register!</button>
        </li>
   </ul> 
</form>


</body>
</html>