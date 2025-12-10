<?php 
session_start();

if( !isset($_SESSION["login"]) ) {
    header("Location: login.php");
    exit;

}


require 'functions.php';

// cek apakah tombol submit sudah ditekan atau belum
if( isset($_POST["submit"]) ) {


    // cek apakah data berhasil ditambahkan atau tidak
    if(tambah($_POST) > 0 ) {
        echo "
            <script>
                alert('Data successfully added!');
                document.location.href = 'index.php';
            </script>
            ";
    } else {
        echo "
            <script>
                alert('Data failed added!');
                document.location.href = 'index.php';
            </script>
            ";
    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Movie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Add Movie Data</h1>

    <form action="" method="post" enctype="multipart/form-data">

        <ul>
            <li>
                <label for="title">Title : </label>
                <input type="text" name="title" id="title" required>
            </li>
            <li>
                <label for="screenWriter">Screen Writer : </label>
                <input type="text" name="screen_writer" id="screenWriter" required>
            </li>
            <li>
                <label for="director">Director : </label>
                <input type="text" name="director" id="director" required>
            </li>
            <li>
                <label for="year_of_release">Year Of Release : </label>
                <input type="text" name="year_of_release" id="year_of_release" required>
            </li>
            <li>
                <label for="poster">Poster : </label>
                <input type="file" name="poster" id="poster">
            </li>
            <li>
                <button type="submit" name="submit">Add!</button>
            </li>
            <li>
                <button class="cancel" type="button" name="cancel" onclick="window.location.href='index.php'">Cancel</button>
            </li>
        </ul>
    </form>
    
</body>
</html>