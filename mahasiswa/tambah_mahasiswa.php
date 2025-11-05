`<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <H2>FORM MAHASISWA</H2>
    <form method="post" action="tambah_aksi_mahasiswa.php">
        <fieldset>
            <legend>Form Input</legend>
            <table>
                <tr>
                    <td>Kode Mahasiswa</td>
                    <td><input type="text" name="kode_mahasiswa"></td>
                </tr>
                <tr>
                    <td>Nama</td>
                    <td><input type="text" name="nama"></td>
                </tr>
                <tr>
                    <td>NIM</td>
                    <td><input type="number" name="nim"></td>
                </tr>
                <tr>
                    <td>Jurusan</td>
                    <td><input type="text" name="jurusan"></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td><input type="text" name="alamat"></td>
                </tr>
                <tr>
                    <td></td>
                    <td><input type="submit" name="SIMPAN"></td>
                </tr>
            </table>
        </fieldset>
    </form>
    <a href="index_mahasiswa.php">Kembali</a>
    <br><br>
    <a href="loginpage.php">Logout</a>
</body>
</html>`