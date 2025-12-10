<?php
require "../functions.php";

$keyword = $_GET["keyword"];

$query = "SELECT * FROM movies
                WHERE
            title LIKE '%$keyword%' OR
            screen_writer LIKE '%$keyword%' OR
            director LIKE '%$keyword%' OR
            year_of_release LIKE '%$keyword%'
            ";
$movies = query($query);

?>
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