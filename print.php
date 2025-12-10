<?php
require_once __DIR__ . '/vendor/autoload.php';

require "functions.php";
$movies = query("SELECT * FROM movies");

$mpdf = new \Mpdf\Mpdf();


$html = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie List</title>
    <link rel="stylesheet" href="css/print.css">
</head>
<body>
    <h1>Movie List</h1>
    <table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>No</th>
        <th>Poster</th>
        <th>Title</th>
        <th>Screen Writer</th>
        <th>Director</th>
        <th>Year Of Release</th>
    </tr>';
    
    $no = 1;
    foreach ( $movies as $rowMovies ) {
        $html .= '<tr>
            <td>'. $no++ .'</td>
            <td><img src="img/'. $rowMovies["poster"] .'" width="80"></td>
            <td>'. $rowMovies["title"] .'</td>
            <td>'. $rowMovies["screen_writer"] .'</td>
            <td>'. $rowMovies["director"] .'</td>
            <td>'. $rowMovies["year_of_release"] .'</td>
        </tr>';
    }


$html .= '</table>
</body>
</html>';


$mpdf->WriteHTML($html);
$mpdf->Output('movie-list.pdf', 'I');

?>
