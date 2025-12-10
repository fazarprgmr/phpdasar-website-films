<?php
session_start();

if( !isset($_SESSION["login"]) ) {
    header("Location: login.php");
    exit;

}


require "functions.php";
$movies = query("SELECT * FROM movies");

// ketika tombol search ditekan
if( isset($_POST["search"]) ) {
    $movies = cari($_POST["keyword"]);
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Page</title>
        <link rel="stylesheet" href="style.css">
        <style>
            .loader {
                width: 100px;
                z-index: -5;
                left: 250;
                position: fixed;
                top: 230px;
                display: none;   

            }

            @media print {
                .alogout {
                    display: none;
                }
            }
        </style>
        <script src="js/jquery-3.7.1.min.js"></script>
        <script src="js/scripts.js"></script>       
</head>
<body>

<h1>Movie List</h1>


<a href="tambah.php" class="action-btn add-btn">Add Movie</a>
<br><br>
<a href="logout.php" class="alogout">Log out</a> | <a href="print.php" target="_blank">Print</a>

<form action="" method="post" class="search-container">

    <input type="text" name="keyword" class="search-input" 
            autofocus placeholder="Search movie title, writer, or director..." 
            autocomplete="off" id="keyword">
    <button type="submit" name="search" class="search-btn" id="button-search">Search!</button>

</form>
<img src="img/loader.gif" class="loader">

<br>
<div id="container">
<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>No</th>
        <th>Action</th>
        <th>Poster</th>
        <th>Title</th>
        <th>Screen Writer</th>
        <th>Director</th>
        <th>Year Of Release</th>
    </tr>
    
    <?php $no = 1; ?>
    <?php foreach ( $movies as $rowMovies ) : ?>
    <tr>
        <td><?= $no ?></td>
        <td> 
            <a href="edit.php?id=<?= $rowMovies["id"] ?>" class="action-btn edit-btn">Edit</a>
            <a href="hapus.php?id=<?= $rowMovies["id"] ?>" class="action-btn delete-btn" onclick="return confirm('Sure?!')">Delete</a>
        </td>
        <td><img src="img/<?= $rowMovies["poster"] ?>" alt="" width="80"></td>
        <td><?= $rowMovies["title"] ?></td>
        <td><?= $rowMovies["screen_writer"] ?></td>
        <td><?= $rowMovies["director"] ?></td>
        <td><?= $rowMovies["year_of_release"] ?></td>
    </tr>
    <?php $no++; ?>
    <?php endforeach; ?>
</table>
</div>

</body>
</html>