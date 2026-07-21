<?php
include 'config.php';
$result = mysqli_query($koneksi, "SELECT * FROM dataMahasiswa ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title><i>Data Mahasiswa</i></title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            padding: 50px;
        }

        .grup-tombol {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }

        table {
            width: 70%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 20px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }

        .btn {
            padding: 6px 15px;
            text-decoration: none;
            color: white;
            border-radius: 150px;
            border: none;
            cursor: pointer;
            font-family: 'Times New Roman', Times, serif;
            font-size: 16px;
        }

        .btn-tambah {
            background-color: #4CAF50;
        }

        .btn-edit {
            background-color: #2196F3;
        }

        .btn-hapus {
            background-color: #f44336;
        }
    </style>
</head>

<body>

    <h2>Data Mahasiswa</h2>

    <form>

        <div class="grup-tombol">
            <a href="add.php" class="btn btn-tambah">+ Tambah Data</a>
            <button type="submit" formaction="edit.php" class="btn btn-edit">Edit</button>
            <button type="submit" formaction="delete.php" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">- Hapus</button>
        </div>

        <table>
            <tr>
                <th>Pilih</th>
                <th>No</th>
                <th>Nama</th>
                <th>NPM</th>
                <th>Prodi</th>
                <th>Fakultas</th>
                <th>Angkatan</th>
            </tr>

            <?php
            $no = 1;

            while ($data = mysqli_fetch_array($result)) {
                echo "<tr>";
                echo "<td><input type='radio' name='id' value='" . $data['id'] . "' required></td>";

                echo "<td>" . $no . "</td>";
                echo "<td>" . $data['nama'] . "</td>";
                echo "<td>" . $data['npm'] . "</td>";
                echo "<td>" . $data['prodi'] . "</td>";
                echo "<td>" . $data['fakultas'] . "</td>";
                echo "<td>" . $data['angkatan'] . "</td>";
                echo "</tr>";

                $no++;
            }
            ?>
        </table>
    </form>

</body>

</html>