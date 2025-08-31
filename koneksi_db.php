
<?php

$host = "localhost";    // server database
$user = "root";         // username MySQL (default root)
$pass = "";             // password MySQL (default kosong di XAMPP)
$db   = "mahasiswa";   // nama database

// buat koneksi
$mysqli = mysqli_connect($host, $user, $pass, $db);

// cek koneksi
if (!$mysqli) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
// echo "Koneksi berhasil!";

?>