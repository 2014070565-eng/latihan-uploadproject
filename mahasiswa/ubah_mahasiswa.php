<?php
// koneksi database
include 'koneksi_mahasiswa.php';

// menangkap data yang di kirim dari form
$kode_mahasiswa=$_POST['kode_mahasiswa'];
$nama=$_POST['nama'];
$nim=$_POST['nim'];
$jurusan=$_POST['jurusan'];
$alamat=$_POST['alamat'];

// update data ke database
mysqli_query($koneksi, "update datamahasiswa set nama='$nama', nim='$nim', jurusan='$jurusan', alamat='$alamat' where kode_mahasiswa='$kode_mahasiswa'");

// mengalihkan halaman kembali ke index.php
header("location:index_mahasiswa.php");
?>