<?php 
// koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "phpdasar");


function query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while ( $row = mysqli_fetch_assoc($result) ) {
        $rows[] = $row; 
    }
    return $rows;
}

function tambah($data) {
    global $conn;
    $title = htmlspecialchars($data["title"]);
    $screen_writer = htmlspecialchars($data["screen_writer"]);
    $director = htmlspecialchars($data["director"]);
    $year_of_release = htmlspecialchars($data["year_of_release"]);
    
    //upload gambar
    $poster = upload();
    if ( !$poster ) {
        return false;
    }

    // query insert data
    $query = "INSERT INTO movies
                (title, screen_writer, director, year_of_release, poster)
                VALUES
                ('$title', '$screen_writer', '$director', $year_of_release, '$poster')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}


function hapus($id) {
    global $conn;
    mysqli_query($conn, "DELETE FROM movies WHERE id = $id");

    return mysqli_affected_rows($conn);
}

function edit($data) {
    global $conn;

    $id = $data["id"];
    $title = htmlspecialchars($data["title"]);
    $screen_writer = htmlspecialchars($data["screen_writer"]);
    $director = htmlspecialchars($data["director"]);
    $year_of_release = htmlspecialchars($data["year_of_release"]);
    $posterLama = htmlspecialchars($data["posterLama"]);

    // cek apakah user pilih gambar baru atau tidak
    if( $_FILES['poster']['error'] === 4 ) {
        $poster = $posterLama;
    } else {
        $poster = upload();
    }

    
    // query insert data
    $query = "UPDATE movies SET
                title = '$title',
                screen_writer = '$screen_writer',
                director = '$director',
                year_of_release = $year_of_release,
                poster = '$poster'
                WHERE id = $id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function cari($keyword) {
    $query = "SELECT * FROM movies
                WHERE
                title LIKE '%$keyword%' OR
                screen_writer LIKE '%$keyword%' OR
                director LIKE '%$keyword%' OR
                year_of_release LIKE '%$keyword%'
                ";
    
    return query($query);
}

function upload() {
    $nameFile = $_FILES['poster']['name'];
    $ukuranFile = $_FILES['poster']['size'];
    $error = $_FILES['poster']['error'];
    $tmpName = $_FILES['poster']['tmp_name'];

    // cek apakah tidak ada gambar yang diupload
    if ( $error === 4 ) {
        echo "<script>
                alert('Please select an image to upload!');
             </script>";
             return false;
    }

    // cek apakah yang diupload adalah gambar
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $nameFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));

    if( !in_array($ekstensiGambar, $ekstensiGambarValid) ) {
        echo "<script>
                alert('The uploaded file is not an image!, please upload file jpg/jpeg/png');
             </script>";
             return false;
    }

    // cek jika ukurannya terlalu besar
    if ( $ukuranFile > 2000000 ) {
        echo "<script>
                alert('The uploaded image size is too big!, max 2MB');
             </script>";
             return false;
    }

    // lolos pengecekan, gambar siap diupload
    // generate nama gambar baru
    $nameFileBaru = uniqid();
    $nameFileBaru .= '.';
    $nameFileBaru .= $ekstensiGambar;


    move_uploaded_file($tmpName, 'img/' . $nameFileBaru);
    return $nameFileBaru;
}

function registration($data) {
    global $conn;

    $email = strtolower(stripslashes($data["email"]));
    $username = strtolower(stripslashes($data["username"]));
    $password = mysqli_real_escape_string($conn, $data["password"]);
    $confirmPassword = mysqli_real_escape_string($conn, $data["confirm-password"]);


    // cek username sudah ada atau belum
    $result = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username'");
    if ( mysqli_fetch_assoc($result) ) {
        echo "<script>
                alert('Username already exists!');
             </script>";
             return false;
    }


    // konfirmasi password
    if ( $password !== $confirmPassword ) {
        echo "<script>
                alert('Password confirmation does not match!');
             </script>";
             return false;
    }
    
    // enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);
    

    // tambahkan user baru ke database
    $query = ("INSERT INTO users (
                email, username, password) VALUES
                ('$email', '$username', '$password')");
                
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);

}










?>