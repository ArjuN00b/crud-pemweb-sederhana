<?php
include 'config.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    $hapus = mysqli_query($koneksi, "DELETE FROM dataMahasiswa WHERE id=$id");

    if ($hapus) {
        header("Location: index.php");
        exit;
    } else {
        die("Gagal Menghapus Data : " . mysqli_error($koneksi));
    }
} else {
    header("Location: index.php");
    exit;
}
