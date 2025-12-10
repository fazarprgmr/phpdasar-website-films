<?php
session_start();
require "functions.php";

// cek cookie
if( isset($_COOKIE["id"]) && ($_COOKIE["username"]) ) {
    $id = $_COOKIE["id"];
    $username = $_COOKIE["username"];

    // ambil username berdasarkan id nya
    $result = mysqli_query($conn, "SELECT username FROM users WHERE id = $id");
    $row = mysqli_fetch_assoc($result);

    // cek cookie dan username
    if( $username === hash("sha256", $row["username"]) ) {
        $_SESSION["login"] = true;
    }

    

}

if( isset($_SESSION["login"]) ) {
    header("Location: index.php");
    exit;
}


if( isset($_POST["login"]) ) {

    $username = $_POST["username"];
    $password = $_POST["password"];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");


    if( mysqli_num_rows($result) === 1 ) {

        // cek password
        $row = mysqli_fetch_assoc($result);
        if( password_verify($password, $row["password"]) ) {
            // set session
            $_SESSION["login"] = true;

            // cek remember me
            if( isset($_POST["remember"]) ) {
                // buat cookie
                setcookie("id", $row["id"], time() + 120);
                setcookie("username",hash("sha256", $row["username"]), time() + 120);
            }
            
            header("Location: index.php");
            exit;
        } 
    }

    $error = true;


}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        .label {
            display: block;
        }
    </style>
</head>
<body>

<?php if( isset($error) ) : ?> 
    <p style="color: red; font-style: italic;">Username / Password incorrect!</p>
<?php endif; ?>

<h1>Login Page</h1>

<form action="" method="post">
    <ul>
        <li>
            <label class="label" for="username">Username :</label>
            <input type="text" name="username" id="username">
        </li>
        <li>
            <label class="label" for="password">Password :</label>
            <input type="password" name="password" id="password">
        </li>
        <li>
            <input type="checkbox" name="remember" id="remember">
            <label for="remember">Remember me</label>
        </li>
        <li>
            <button type="submit" name="login">Login</button>
        </li>
    </ul>
</form>
    
</body>
</html>