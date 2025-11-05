<?php
// Simple login handler — validates a single hard-coded credential pair
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username=='admin' && $password=='admin1234'){
        echo "Login Berhasil. Selamat Datang ".$username."!";
        header("location:tambah_mahasiswa.php");
    } else {
        echo "Username atau Password Anda Salah. Silahkan coba lagi.";
    }
}