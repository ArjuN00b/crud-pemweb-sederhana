    <?php
    include 'config.php';

    if (isset($_POST['Update'])) {
        $id = $_POST['id'];
        $nama = $_POST['nama'];
        $npm = $_POST['npm'];
        $prodi = $_POST['prodi'];
        $fakultas = $_POST['fakultas'];
        $angkatan = $_POST['angkatan'];

        mysqli_query($koneksi, "UPDATE dataMahasiswa SET nama='$nama', npm='$npm', prodi='$prodi', fakultas='$fakultas', angkatan='$angkatan' WHERE id=$id");

        header("Location: index.php");
        exit;
    }

    $id = $_GET['id'];
    $result = mysqli_query($koneksi, "SELECT * FROM dataMahasiswa WHERE id=$id");
    $data = mysqli_fetch_array($result);
    ?>

    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <title>Edit Data Mahasiswa</title>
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

            .btn-edit {
                background-color: #ff9800;
            }

            .btn-kembali {
                background-color: #2196F3;
            }

            .grup-tombol {
                display: flex;
                gap: 15px;
                padding-top: 25px;
            }
        </style>
    </head>

    <body>

        <h2>Edit Data Mahasiswa</h2>

        <form action="edit.php" method="POST">

            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

            <table>
                <tr>
                    <td>Nama</td>
                    <td><input type="text" name="nama" value="<?php echo $data['nama']; ?>" required></td>
                </tr>
                <tr>
                    <td>NPM</td>
                    <td><input type="text" name="npm" value="<?php echo $data['npm']; ?>" required></td>
                </tr>
                <tr>
                    <td>Program Studi</td>
                    <td><input type="text" name="prodi" value="<?php echo $data['prodi']; ?>" required></td>
                </tr>
                <tr>
                    <td>Fakultas</td>
                    <td><input type="text" name="fakultas" value="<?php echo $data['fakultas']; ?>" required></td>
                </tr>
                <tr>
                    <td>Angkatan</td>
                    <td><input type="text" name="angkatan" value="<?php echo $data['angkatan']; ?>" required></td>
                </tr>
                <tr>
                    <td></td>
                    <td class="grup-tombol">
                        <input type="submit" name="Update" value="Update Data" class="btn btn-edit">
                        <a href="index.php" class="btn btn-kembali">Batal</a>
                    </td>
                </tr>
            </table>
        </form>

    </body>

    </html>