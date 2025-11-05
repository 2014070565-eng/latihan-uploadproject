<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
    $nama_lengkap = $_POST['nama_lengkap']; // Menangkap nama lengkap dari form
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Enkripsi password

    // Simpan data ke database
    $query = "INSERT INTO users (username, password, nama_lengkap) VALUES ('$username', '$password', '$nama_lengkap')";
    $result = mysqli_query($koneksi, $query);

    // Cek apakah query berhasil
    if ($result) {
        // Redirect ke halaman login setelah registrasi sukses
        echo "<script>alert('Registrasi berhasil! Silakan login.'); 
        window.location='login.php';</script>";
    } else {
        // Tampilkan pesan error jika registrasi gagal
        echo "Gagal mendaftar!";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>register</title>
    <link rel="stylesheet" href=style.css>
</head>
<body>
    <div class="container">
        <h2>Register Form</h2>
        <form method="post">
            <fieldset>
                <table>
                    <tr>
                        <td>
                            <label>Nama Lengkap </label>
                        </td>
                        <td>
                            <label> : </label>
                        </td>
                        <td>
                            <input type="text" name="nama_lengkap" placeholder="Masukkan Nama Lengkap" required>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label>Username </label>
                        </td>
                        <td>
                            <label> : </label>
                        </td>
                        <td>
                            <input type="text" name="username" placeholder="Masukkan Username" required>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label>Password</label>
                        </td>
                        <td>
                            <label> : </label>
                        </td>
                        <td>
                            <input type="password" name="password" placeholder="Masukkan Password" required>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3" style="text-align: center;">
                            <input type="submit" name="register" value="REGISTER">
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3">
                            <p>Masuk Akun <a href="login.php">Login di sini</a></p>
                        </td>
                    </tr>
                </table>  
            </fieldset>
        </form>
    </div> 
</body>
</html>