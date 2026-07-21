<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Data Mahasiswa</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            padding: 50px;
            text-align: center;
        }

        h2 {
            margin-bottom: 30px;
            color: #333;
        }

        table {
            width: 450px;
            margin: 0 auto;
            text-align: left;
        }

        td {
            padding: 10px;
        }

        td:first-child {
            width: 120px;
            font-weight: bold;
        }

        input[type="text"] {
            width: 100%;
            padding: 8px;
            font-family: 'Times New Roman', Times, serif;
            font-size: 16px;
            box-sizing: border-box;
        }

        .btn {
            padding: 8px 15px;
            text-decoration: none;
            color: white;
            border-radius: 150px;
            border: none;
            cursor: pointer;
            font-family: 'Times New Roman', Times, serif;
            font-size: 16px;
            display: inline-block;
            text-align: center;
        }

        .btn-tambah {
            background-color: #4CAF50;
        }

        .btn-kembali {
            background-color: #2196F3;
        }

        .grup-tombol {
            display: flex;
            gap: 15px;
            padding-top: 30px;
        }

        .pesan {
            margin-top: 25px;
            font-size: 20px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <h2>Tambah Data Mahasiswa Baru</h2>
    <form action="add.php" method="POST">
        <table>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" required></td>
            </tr>
            <tr>
                <td>NPM</td>
                <td><input type="text" name="npm" required></td>
            </tr>
            <tr>
                <td>Program Studi</td>
                <td><input type="text" name="prodi" required></td>
            </tr>
            <tr>
                <td>Fakultas</td>
                <td><input type="text" name="fakultas" required></td>
            </tr>
            <tr>
                <td>Angkatan</td>
                <td><input type="text" name="angkatan" required></td>
            </tr>
            <tr>
                <td></td>
                <td class="grup-tombol">
                    <input type="submit" name="Submit" value="Simpan Data" class="btn btn-tambah">
                    <a href="index.php" class="btn btn-kembali">Batal</a>
                </td>
            </tr>
        </table>
    </form>

    <?php
    if (isset($_POST['Submit'])) {
        $nama = $_POST['nama'];
        $npm = $_POST['npm'];
        $prodi = $_POST['prodi'];
        $fakultas = $_POST['fakultas'];
        $angkatan = $_POST['angkatan'];

        include 'config.php';

        $result = mysqli_query($koneksi, "INSERT INTO dataMahasiswa(nama, npm, prodi, fakultas, angkatan) VALUES('$nama','$npm','$prodi','$fakultas','$angkatan')");

        if ($result) {
            echo "<div class='pesan' style='color: green;'>Data berhasil ditambahkan!</div>";
        } else {
            echo "<div class='pesan' style='color: red;'>Gagal menambahkan data.</div>";
        }
    }
    ?>
</body>

</html>