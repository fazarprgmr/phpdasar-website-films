<?php 
session_start();

if( !isset($_SESSION["login"]) ) {
    header("Location: login.php");
    exit;

}


require 'functions.php';

// ambil data di url
$id = $_GET["id"];

// query data movie berdasarkan id
$movie = query("SELECT * FROM movies WHERE id = $id")[0];


// cek apakah tombol submit sudah ditekan atau belum
if( isset($_POST["submit"]) ) {
    

    // cek apakah data berhasil diubah atau tidak
    if( edit($_POST) > 0 ) {
        echo "
            <script>
                alert('Data successfully edit!');
                document.location.href = 'index.php';
            </script>
            ";
    } else {
        echo "
            <script>
                alert('Data failed edit!');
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
    <title>Edit Movie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit Movie Data</h1>

    <form action="" method="post" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?= $movie["id"]; ?>">
        <input type="hidden" name="posterLama" value="<?= $movie["poster"]; ?>">
        <ul>
            <li>
                <label for="title">Title : </label>
                <input type="text" name="title" id="title" required value="<?= $movie["title"]; ?>">
            </li>
            <li>
                <label for="screenWriter">Screen Writer : </label>
                <input type="text" name="screen_writer" id="screenWriter" required value="<?= $movie["screen_writer"]; ?>">
            </li>
            <li>
                <label for="director">Director : </label>
                <input type="text" name="director" id="director" required value="<?= $movie["director"]; ?>">
            </li>
            <li>
                <label for="year_of_release">Year Of Release : </label>
                <input type="text" name="year_of_release" id="year_of_release" required value="<?= $movie["year_of_release"]; ?>">
            </li>
            <li>
                <label for="poster">Poster : </label>
                <img src="img/<?= $movie['poster'] ?>" alt="" width="80px"><br>
                <input type="file" name="poster" id="poster">
            </li>
            <li>
                <button type="submit" name="submit">Edit!</button>
            </li>
            <li>
                <button class="cancel" type="button" name="cancel" onclick="window.location.href='index.php'">Cancel</button>
            </li>
        </ul>
    </form>
    
</body>
</html>