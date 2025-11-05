<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="tambah_mahasiswa.php">TAMBAH MAHASISWA</a>
    <br>
    <table border="1">
        <tr>
            <th>Kode Mahasiswa</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jurusan</th>
            <th>Alamat</th>
        </tr>
        <?php
        include 'koneksi_mahasiswa.php';
        $datamahasiswa = mysqli_query($koneksi, "select * from datamahasiswa");
        while($d = mysqli_fetch_array($datamahasiswa)){
        ?>
            <tr>
                <td><?php echo $d['kode_mahasiswa']; ?></td>
                <td><?php echo $d['nama']; ?></td>
                <td><?php echo $d['nim']; ?></td>
                <td><?php echo $d['jurusan']; ?></td>
                <td><?php echo $d['alamat']; ?></td>
                <td>
                    <a href="update_mahasiswa.php?id=<?php echo $d['kode_mahasiswa']; ?>">UPDATE</a>
                    <a href="delete_mahasiswa.php?id=<?php echo $d['kode_mahasiswa']; ?>">DELETE</a>
                </td>
            </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>