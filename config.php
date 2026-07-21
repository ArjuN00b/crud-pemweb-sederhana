<?php
$host = "localhost";
$user = "ArjunaSRN";
$pass = "vanilla246";
$db = "mahasiswa";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi DB Gagal" . mysqli_connect_error());
} else {
    // echo "DB Berhasil Tersambung";
}
